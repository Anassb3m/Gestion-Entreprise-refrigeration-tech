<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonCommandeProduct extends Model
{
    use \App\Models\Concerns\BelongsToOrganization;
    use HasFactory;

    protected $fillable = [
        'bon_commande_id', 'reference', 'designation', 'unite', 'quantite', 'prix_unitaire',
    ];

    public function bonCommande()
    {
        return $this->belongsTo(BonCommande::class);
    }
}
