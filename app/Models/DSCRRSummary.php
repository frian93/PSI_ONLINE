<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DSCRRSummary extends Model
{
    use HasFactory;
    protected $table = 'dscrr_summaries';
    protected $guarded = [];
    protected $casts = [
        'transaction_date' => 'date',
    ];
}
