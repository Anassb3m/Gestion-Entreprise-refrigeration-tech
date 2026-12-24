<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonLivraisonProduct extends Model
{
    use \App\Models\Concerns\BelongsToOrganization;
    use HasFactory;

    protected $fillable = [
        'bon_livraison_id', 'reference', 'designation', 'unite', 'quantite', 'prix_unitaire',
    ];

    public function bonLivraison()
    {
        return $this->belongsTo(BonLivraison::class);
    }
}
