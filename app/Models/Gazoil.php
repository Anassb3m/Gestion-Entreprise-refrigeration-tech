<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gazoil extends Model
{
    use \App\Models\Concerns\BelongsToOrganization;
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'date', 'numero', 'montant', 'technicien', 'deplacement', 'vehicule', 'kilometre', 'remarque', 'employe_id',
    ];

    protected $casts = [
        'date' => 'date',
        'montant' => 'float',
        'kilometre' => 'integer',
    ];

    public function employe()
    {
        return $this->belongsTo(Employe::class);
    }
}
