<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DSCRRTransaction extends Model
{
    use HasFactory;
    protected $table = 'dscrr_transactions';
    protected $guarded = [];
    protected $casts = [
        'transaction_date' => 'date',
    ];
}
