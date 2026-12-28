<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Distribution;
use App\Models\DistributionCycle;
use App\Models\InventoryItem;
use App\Models\InventoryTransaction;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;

class DistributionReceiveTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->createTestTables();
    }

    private function createTestTables(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('national_id')->nullable();
            $table->string('full_name');
            $table->string('phone')->nullable();
            $table->string('password');
            $table->string('role');
            $table->boolean('is_active')->default(true);
            $table->boolean('must_change_password')->default(false);
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('aid_packages', function (Blueprint $table) {
            $table->id();
            $table->string('package_name');
            $table->text('description')->nullable();
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('distribution_cycles', function (Blueprint $table) {
            $table->id();
            $table->string('cycle_name');
            $table->unsignedBigInteger('package_id');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->integer('allocated_packages')->default(0);
            $table->string('status');
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('distributions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cycle_id')->nullable();
            $table->unsignedBigInteger('family_id');
            $table->unsignedBigInteger('package_id');
            $table->date('distribution_date');
            $table->string('status');
            $table->unsignedBigInteger('received_by')->nullable();
            $table->text('notes')->nullable();
        });

        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->string('item_type');
            $table->unsignedBigInteger('aid_package_id')->nullable();
            $table->decimal('quantity', 10, 2)->default(0);
            $table->string('unit');
            $table->date('expiry_date')->nullable();
        });

        Schema::create('inventory_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inventory_item_id');
            $table->string('transaction_type');
            $table->decimal('quantity', 10, 2);
            $table->string('donor_name')->nullable();
            $table->date('received_date')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('distribution_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('distribution_id');
            $table->string('action');
            $table->unsignedBigInteger('action_by')->nullable();
            $table->timestamp('action_date')->useCurrent();
            $table->text('notes')->nullable();
        });
    }

    private function createAdmin(string $nationalId = 'TESTADMIN'): User
    {
        return User::create([
            'full_name' => 'Test Admin',
            'national_id' => $nationalId,
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
            'must_change_password' => false,
        ]);
    }

    private function createPackage(string $name = 'Test Package'): \App\Models\AidPackage
    {
        return \App\Models\AidPackage::create([
            'package_name' => $name,
            'description' => 'Test only',
        ]);
    }

    private function createCycle(
        int $packageId,
        string $status = 'active',
        string $name = 'Test Cycle'
    ): DistributionCycle {
        return DistributionCycle::create([
            'cycle_name' => $name,
            'package_id' => $packageId,
            'start_date' => now()->toDateString(),
            'allocated_packages' => 1,
            'status' => $status,
        ]);
    }

    private function createDistribution(
        int $cycleId,
        int $packageId,
        int $familyId,
        string $status = 'pending'
    ): Distribution {
        return Distribution::create([
            'cycle_id' => $cycleId,
            'family_id' => $familyId,
            'package_id' => $packageId,
            'distribution_date' => now()->toDateString(),
            'status' => $status,
        ]);
    }

    private function createInventory(
        int $packageId,
        float $quantity
    ): InventoryItem {
        return InventoryItem::create([
            'item_name' => 'Ready Package',
            'item_type' => 'ready_package',
            'aid_package_id' => $packageId,
            'quantity' => $quantity,
            'unit' => 'package',
        ]);
    }

    // 1. منع استلام الطرد مرتين
    public function test_distribution_cannot_be_received_twice(): void
    {
        $user = $this->createAdmin();
        $package = $this->createPackage();
        $cycle = $this->createCycle($package->id);
        $inventory = $this->createInventory($package->id, 5);

        $distribution = $this->createDistribution(
            $cycle->id,
            $package->id,
            100
        );

        $this->actingAs($user);

        // الاستلام الأول
        $this->post(route('distributions.receive', $distribution->id))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('distributions', [
            'id' => $distribution->id,
            'status' => 'received',
        ]);

        $this->assertEquals(
            4,
            (float) InventoryItem::find($inventory->id)->quantity
        );

        // الاستلام الثاني
        $this->post(route('distributions.receive', $distribution->id))
            ->assertSessionHasErrors('distribution');

        // التأكد من عدم حدوث خصم أو تسجيل إضافي
        $this->assertEquals(
            4,
            (float) InventoryItem::find($inventory->id)->quantity
        );

        $this->assertEquals(
            1,
            InventoryTransaction::where('reference_id', $distribution->id)->count()
        );

        $this->assertEquals(
            1,
            $distribution->history()->where('action', 'received')->count()
        );
    }

    // 2. منع الاستلام عند نفاد المخزون
    public function test_distribution_cannot_be_received_when_inventory_is_empty(): void
    {
        $user = $this->createAdmin('TESTEMPTY');
        $package = $this->createPackage('Empty Package');
        $cycle = $this->createCycle($package->id);
        $inventory = $this->createInventory($package->id, 0);

        $distribution = $this->createDistribution(
            $cycle->id,
            $package->id,
            200
        );

        $this->actingAs($user);

        $this->post(route('distributions.receive', $distribution->id))
            ->assertSessionHasErrors('inventory');

        $this->assertEquals(
            0,
            (float) InventoryItem::find($inventory->id)->quantity
        );

        $this->assertDatabaseHas('distributions', [
            'id' => $distribution->id,
            'status' => 'pending',
        ]);

        $this->assertEquals(
            0,
            InventoryTransaction::where('reference_id', $distribution->id)->count()
        );
    }

    // 3. منع الاستلام في دورة غير نشطة
    public function test_distribution_cannot_be_received_when_cycle_is_not_active(): void
    {
        $user = $this->createAdmin('TESTINACTIVE');
        $package = $this->createPackage('Inactive Package');
        $cycle = $this->createCycle(
            $package->id,
            'completed',
            'Inactive Cycle'
        );

        $inventory = $this->createInventory($package->id, 5);

        $distribution = $this->createDistribution(
            $cycle->id,
            $package->id,
            300
        );

        $this->actingAs($user);

        $this->post(route('distributions.receive', $distribution->id))
            ->assertSessionHasErrors('distribution');

        $this->assertEquals(
            5,
            (float) InventoryItem::find($inventory->id)->quantity
        );

        $this->assertDatabaseHas('distributions', [
            'id' => $distribution->id,
            'status' => 'pending',
        ]);

        $this->assertEquals(
            0,
            InventoryTransaction::where('reference_id', $distribution->id)->count()
        );
    }

    // 4. منع إكمال دورة تحتوي على عمليات معلقة
    public function test_cycle_cannot_be_completed_while_pending_distributions_exist(): void
    {
        $user = $this->createAdmin('TESTCOMPLETE');
        $package = $this->createPackage('Complete Package');
        $cycle = $this->createCycle($package->id);

        $distribution = $this->createDistribution(
            $cycle->id,
            $package->id,
            401
        );

        $this->actingAs($user);

        $this->post(route('distribution-cycles.complete', $cycle->id))
            ->assertSessionHasErrors('cycle');

        $this->assertDatabaseHas('distribution_cycles', [
            'id' => $cycle->id,
            'status' => 'active',
        ]);

        $this->assertDatabaseHas('distributions', [
            'id' => $distribution->id,
            'status' => 'pending',
        ]);
    }

    // 5. إلغاء الدورة والعمليات المعلقة مع الاحتفاظ بالسجل
    public function test_cycle_can_be_cancelled_and_pending_distributions_are_preserved_as_cancelled(): void
    {
        $user = $this->createAdmin('TESTCANCEL');
        $package = $this->createPackage('Cancel Package');
        $cycle = $this->createCycle($package->id);

        $distribution = $this->createDistribution(
            $cycle->id,
            $package->id,
            402
        );

        $this->actingAs($user);

        $this->post(route('distribution-cycles.cancel', $cycle->id))
            ->assertRedirect();

        $this->assertDatabaseHas('distribution_cycles', [
            'id' => $cycle->id,
            'status' => 'cancelled',
        ]);

        $this->assertDatabaseHas('distributions', [
            'id' => $distribution->id,
            'status' => 'cancelled',
        ]);

        $this->assertDatabaseHas('distribution_history', [
            'distribution_id' => $distribution->id,
            'action' => 'distribution_cancelled',
        ]);
    }
}
