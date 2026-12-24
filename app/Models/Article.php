<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use \App\Models\Concerns\BelongsToOrganization;
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference', 'designation', 'unite', 'prix_achat', 'prix_vente', 'quantite', 'emplacement', 'fournisseur_id',
    ];

    protected $casts = [
        'prix_achat' => 'float',
        'prix_vente' => 'float',
        'quantite' => 'integer',
    ];

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function mouvementStocks()
    {
        return $this->hasMany(MouvementStock::class);
    }
}
