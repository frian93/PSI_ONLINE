<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdjustSummary extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function adjustItemized()
    {
        return $this->hasMany(AdjustItemized::class, 'adjust_id', 'id');
    }
}
