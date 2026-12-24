<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use \App\Models\Concerns\BelongsToOrganization;
    use HasFactory, SoftDeletes;

    protected $fillable = ['nom', 'adresse', 'telephone'];

    public function factures()
    {
        return $this->hasMany(Facture::class);
    }

    public function encaissementClients()
    {
        return $this->hasMany(EncaissementClient::class);
    }

    public function mouvementStocks()
    {
        return $this->hasMany(MouvementStock::class);
    }
}
