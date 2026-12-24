<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MouvementStock extends Model
{
    use \App\Models\Concerns\BelongsToOrganization;
    use HasFactory;

    protected $fillable = [
        'date', 'type_operation', 'article_id', 'responsable', 'entree', 'sortie', 'fournisseur_id', 'client_id', 'ville', 'numero_rapport', 'prix_achat', 'prix_vente',
    ];

    protected $casts = [
        'date' => 'date',
        'entree' => 'integer',
        'sortie' => 'integer',
        'prix_achat' => 'float',
        'prix_vente' => 'float',
    ];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }
}
