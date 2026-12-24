<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Facture extends Model
{
    use \App\Models\Concerns\BelongsToOrganization;
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'trimestre_id', 'date', 'nom_client', 'adresse_client', 'ice_client', 'total', 'numero',
    ];

    protected $casts = [
        'issuer' => 'array',
        'date' => 'date',
        'total' => 'float',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function trimestre()
    {
        return $this->belongsTo(Trimestre::class);
    }

    public function products()
    {
        return $this->hasMany(FactureProduct::class);
    }

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function payments()
    {
        return $this->hasMany(EncaissementClient::class);
    }

    public function label(): string
    {
        return match ($this->stage) {
            'draft' => 'Brouillon','canceled' => 'Annulée','credit' => 'Avoir','credited' => 'Avoir émis',
            default => ! $this->work_order_id ? 'Validée' : ($this->balance() === 0 ? 'Payée' : ($this->payments->isEmpty() ? 'Validée' : 'Partiellement payée')),
        };
    }

    public function balance(): int
    {
        if ($this->stage !== 'issued') {
            return 0;
        }

        return (int) round($this->total * 100) - $this->payments->sum(fn ($payment) => (int) round($payment->montant_debit * 100));
    }
}
