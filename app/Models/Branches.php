<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branches extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function uploadOnBranches()
    {
        return $this->hasMany(DSCRRSummary::class, 'branch', 'branch_code');
    }
}
