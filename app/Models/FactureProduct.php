<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FactureProduct extends Model
{
    use HasFactory;
    protected $fillable = [
        'facture_id', 'reference', 'designation', 'unite', 'quantite', 'prix_unitaire'
    ];
    public function facture() { return $this->belongsTo(Facture::class); }
}
