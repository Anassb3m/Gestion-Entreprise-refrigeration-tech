<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cheque extends Model
{
    use \App\Models\Concerns\BelongsToOrganization;
    use HasFactory;

    protected $fillable = [
        'numero', 'date', 'description', 'facture', 'beneficiere', 'montant_debit', 'montant_credite', 'encaisse_le', 'regle',
    ];

    protected $casts = [
        'date' => 'date',
        'encaisse_le' => 'date',
        'montant_debit' => 'float',
        'montant_credite' => 'float',
        'regle' => 'boolean',
    ];
}
