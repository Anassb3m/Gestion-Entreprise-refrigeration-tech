<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OperationCaisse extends Model
{
    use \App\Models\Concerns\BelongsToOrganization;
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'date', 'description', 'type', 'montant', 'mode_paiement', 'categorie', 'responsable',
    ];
}
