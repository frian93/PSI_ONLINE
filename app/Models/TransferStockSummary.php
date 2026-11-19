<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransferStockSummary extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function TsItemized()
    {
        return $this->hasMany(TransferStockItemized::class, 'ts_id', 'id');
    }

    // public function TsSerialized()
    // {
    //     return $this->hasMany(TransferStockSerialized::class, 'ts_id', 'id');
    // }
}
