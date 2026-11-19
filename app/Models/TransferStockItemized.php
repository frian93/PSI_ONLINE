<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransferStockItemized extends Model
{
    use HasFactory;
    protected $guarded = [];


    public function itemSerialized()
    {
        return $this->hasMany(TransferStockSerialized::class, 'ts_id', 'ts_id');
    }

    public function summarizeTsItems()
    {
        return $this->hasOne(TransferStockSummary::class, 'id', 'ts_id');
    }

    public function TsSerialized()
    {
        return $this->hasMany(TransferStockSerialized::class, 'mcode', 'mcode');
    }
}
