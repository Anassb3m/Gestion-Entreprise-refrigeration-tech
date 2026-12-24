<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkOrder extends Model
{
    use BelongsToOrganization;
    use SoftDeletes;

    public const STATUSES = [
        'new',
        'scheduled',
        'in_progress',
        'completed',
        'canceled',
    ];

    protected $fillable = [
        'reference',
        'customer_site_id',
        'equipment_asset_id',
        'assigned_employee_id',
        'created_by_user_id',
        'category',
        'priority',
        'status',
        'title',
        'description',
        'scheduled_at',
        'completed_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(CustomerSite::class, 'customer_site_id');
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(EquipmentAsset::class, 'equipment_asset_id');
    }

    public function assignedEmployee(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'assigned_employee_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(WorkOrderEvent::class)->latest();
    }

    public function rapports(): HasMany
    {
        return $this->hasMany(Rapport::class);
    }

    public function parts()
    {
        return $this->hasMany(JobPart::class);
    }

    public function invoice()
    {
        return $this->hasOne(Facture::class);
    }

    public function draftTotal(): int
    {
        return \App\Services\CommercialDocument::totals($this->draftSubtotal(), 0, (int) $this->tax_bp)['total'];
    }

    public function draftSubtotal(): int
    {
        return (int) $this->labor_cents + $this->parts->sum(fn ($part) => $part->unit_cents * $part->quantite);
    }
}
