<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;

class JobPart extends Model
{
    use BelongsToOrganization;

    protected $fillable = ['article_id', 'user_id', 'designation', 'unite', 'reference', 'quantite', 'unit_cents'];

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class);
    }
}
