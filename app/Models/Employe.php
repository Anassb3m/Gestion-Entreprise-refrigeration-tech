<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employe extends Model
{
    use \App\Models\Concerns\BelongsToOrganization;
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nom', 'fonction', 'salaire', 'salaire_jour', 'voiture', 'gazoil', 'ropa', 'charge_directe', 'total',
    ];

    protected $casts = [
        'salaire' => 'float',
        'salaire_jour' => 'float',
        'charge_directe' => 'float',
        'total' => 'float',
    ];

    public function tachePlannings()
    {
        return $this->hasMany(TachePlanning::class);
    }

    public function gazoils()
    {
        return $this->hasMany(Gazoil::class);
    }

    public function reparations()
    {
        return $this->hasMany(Reparation::class);
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }
}
