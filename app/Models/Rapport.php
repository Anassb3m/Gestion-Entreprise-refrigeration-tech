<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rapport extends Model
{
    use HasFactory;
    protected $fillable = [
        'client_id', 'start_date', 'end_time', 'reason', 'components', 'work_report', 'materials', 'recommendations', 'photo', 'created_by'
    ];
    protected $casts = [
        'start_date' => 'datetime',
        'end_time' => 'string',
        'components' => 'array',
    ];
    public function client() { return $this->belongsTo(Client::class); }
    public function creator() { return $this->belongsTo(Employe::class, 'created_by'); }
    public function technicians() { return $this->belongsToMany(Employe::class, 'rapport_technician', 'rapport_id', 'technician_id'); }
}
