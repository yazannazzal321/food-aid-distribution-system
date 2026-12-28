<?php

namespace App\Http\Controllers;

use App\Models\AidPackage;
use App\Services\PackagePreparationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class PackagePreparationController extends Controller
{

    public function index()
    {
        $packages = AidPackage::with('packageItems.inventoryItem')
            ->orderBy('package_name')
            ->get();

        $packageData = $packages->map(function ($package) {
            return [
                'id' => $package->id,
                'items' => $package->packageItems->map(function ($packageItem) {
                    return [
                        'name' => $packageItem->inventoryItem->item_name ?? 'صنف غير موجود',
                        'quantity' => (float) $packageItem->quantity,
                        'available' => (float) ($packageItem->inventoryItem->quantity ?? 0),
                        'unit' => $packageItem->inventoryItem->unit ?? '',
                        'item_type' => $packageItem->inventoryItem->item_type ?? '',
                    ];
                })->values(),
            ];
        })->values();

        return view('package-preparation.index', compact(
            'packages',
            'packageData'
        ));
    }


    public function store(
        Request $request,
        PackagePreparationService $preparationService
    ) {
        $validated = $request->validate([
            'package_id' => [
                'required',
                'integer',
                'exists:aid_packages,id',
            ],
            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:10000',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        try {
            $batch = $preparationService->prepare(
                (int) $validated['package_id'],
                (int) $validated['quantity'],
                $request->user()?->id,
                $validated['notes'] ?? null
            );

            return redirect()
                ->route('package-preparation.index')
                ->with(
                    'success',
                    'تم تجهيز ' . $batch->quantity .
                        ' طرد بنجاح. رقم دفعة التجهيز: ' . $batch->id
                );
        } catch (RuntimeException $exception) {
            throw ValidationException::withMessages([
                'quantity' => $exception->getMessage(),
            ]);
        } catch (Throwable $exception) {
            Log::error('Package preparation failed', [
                'package_id' => $validated['package_id'],
                'error' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'حدث خطأ أثناء تجهيز الطرود. لم يتم اعتماد أي تغييرات.'
                );
        }
    }

    // عرض سجل دفعات تجهيز الطرود
    public function history()
    {
        $batches = \App\Models\PackageBatch::with([
            'package',
            'items.inventoryItem',
        ])
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('package-preparation.history', compact('batches'));
    }
}
