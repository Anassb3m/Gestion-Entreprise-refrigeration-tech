<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reparation extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'date', 'operation', 'technicien', 'debit', 'credit', 'employe_id'
    ];
    protected $casts = [
        'date' => 'date',
        'debit' => 'float',
        'credit' => 'float',
    ];
    public function employe() { return $this->belongsTo(Employe::class); }
}
