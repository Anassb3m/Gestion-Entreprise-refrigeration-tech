<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Fournisseur extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['nom', 'adresse', 'telephone'];
    public function articles() { return $this->hasMany(Article::class); }
    public function mouvementStocks() { return $this->hasMany(MouvementStock::class); }
}
