<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Devis extends Model
{
    use \App\Models\Concerns\BelongsToOrganization;
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'trimestre_id', 'date', 'nom_client', 'adresse_client', 'ice_client', 'total', 'numero',
    ];

    protected $casts = [
        'issuer' => 'array',
        'date' => 'date',
        'total' => 'float',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function trimestre()
    {
        return $this->belongsTo(Trimestre::class);
    }

    public function products()
    {
        return $this->hasMany(DevisProduct::class);
    }
}
