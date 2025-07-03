<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TachePlanning extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'date', 'client', 'lieu', 'technicien', 'tache', 'statut', 'employe_id'
    ];
    protected $casts = [
        'date' => 'date',
    ];
    public function employe() { return $this->belongsTo(Employe::class); }
}
