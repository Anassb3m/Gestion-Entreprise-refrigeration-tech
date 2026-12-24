<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EncaissementClient extends Model
{
    use \App\Models\Concerns\BelongsToOrganization;
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'categorie_tier', 'numero_cheque', 'date', 'description', 'facture_associee', 'montant_debit', 'encaisse_par', 'regle', 'client_id',
    ];

    protected $casts = [
        'date' => 'date',
        'montant_debit' => 'float',
        'regle' => 'boolean',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
