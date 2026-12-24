<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EquipmentAsset extends Model
{
    use BelongsToOrganization;
    use SoftDeletes;

    protected $fillable = [
        'customer_site_id',
        'asset_type',
        'manufacturer',
        'model',
        'serial_number',
        'refrigerant',
        'installed_at',
        'status',
        'notes',
    ];

    protected $casts = [
        'installed_at' => 'date',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(CustomerSite::class, 'customer_site_id');
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class);
    }
}
