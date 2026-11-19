<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DSCRRItemized extends Model
{
    use HasFactory;
    protected $table = 'dscrr_itemized';
    protected $guarded = [];

    public function dscBranchName() {
        return $this->hasOne(Branches::class,'branch_code', 'column_AY');
    }
}
