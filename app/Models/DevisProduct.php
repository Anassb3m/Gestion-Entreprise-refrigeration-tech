<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DevisProduct extends Model
{
    use \App\Models\Concerns\BelongsToOrganization;
    use HasFactory;

    protected $fillable = [
        'devis_id', 'reference', 'designation', 'unite', 'quantite', 'prix_unitaire',
    ];

    public function devis()
    {
        return $this->belongsTo(Devis::class);
    }
}
