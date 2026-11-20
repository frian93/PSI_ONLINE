<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Psy\CodeCleaner\FunctionContextPass;

class BreakSummary extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function breakItemized()
    {
        return $this->hasMany(BreakItemized::class, 'break_id', 'id');
    }
}
