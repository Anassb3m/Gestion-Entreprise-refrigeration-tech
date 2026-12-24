<?php

namespace App\Models;

use App\Support\CurrentOrganization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Rapport extends Model
{
    use \App\Models\Concerns\BelongsToOrganization;
    use HasFactory;

    protected $fillable = [
        'client_id',
        'work_order_id',
        'start_date',
        'end_time',
        'reason',
        'components',
        'work_report',
        'materials',
        'recommendations',
        'photo', 'acknowledged_by',
        'created_by',
        'created_by_user_id',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_time' => 'string',
        'components' => 'array',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'created_by');
    }

    public function creatorUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function technicians(): BelongsToMany
    {
        return $this->belongsToMany(Employe::class, 'rapport_technician', 'rapport_id', 'technician_id')
            ->withPivot('organization_id')
            ->wherePivot('organization_id', app(CurrentOrganization::class)->id());
    }
}
