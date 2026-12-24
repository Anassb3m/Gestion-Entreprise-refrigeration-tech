<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Trimestre extends Model
{
    use \App\Models\Concerns\BelongsToOrganization;
    use HasFactory, SoftDeletes;

    protected $fillable = ['nom', 'annee', 'numero'];

    public function factures()
    {
        return $this->hasMany(Facture::class);
    }
}
