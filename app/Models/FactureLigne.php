<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FactureLigne extends Model
{
    use \App\Models\Concerns\BelongsToOrganization;
    use HasFactory;

    protected $fillable = [
        'facture_id', 'designation', 'unite', 'quantite', 'prix_unitaire', 'total',
    ];

    public function facture()
    {
        return $this->belongsTo(Facture::class);
    }
}
