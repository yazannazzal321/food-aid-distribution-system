<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AidPackage extends Model
{
    protected $table = 'aid_packages';

    public $timestamps = false;

    protected $fillable = [
        'package_name',
        'description',
    ];

    public function packageItems(): HasMany
    {
        return $this->hasMany(PackageItem::class, 'package_id');
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class, 'package_id');
    }

    public function batches(): HasMany
    {
        return $this->hasMany(PackageBatch::class, 'package_id');
    }

    public function inventoryItems(): HasMany
    {
        return $this->hasMany(InventoryItem::class, 'aid_package_id');
    }
}
