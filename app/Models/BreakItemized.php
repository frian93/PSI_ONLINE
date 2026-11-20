<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BreakItemized extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function breakSerialized()
    {
        return $this->hasMany(BreakSerialized::class, 'break_id', 'break_id');
    }
}
