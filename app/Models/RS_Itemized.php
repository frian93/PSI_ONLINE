<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RS_Itemized extends Model
{
    use HasFactory;
    protected $table = 'rs_itemized';
    protected $guarded = [];



    public function serial_item()
    {
        return $this->hasMany(RS_Serialized::class, 'mcode', 'mcode');
    }


    // public function serialized_rs()
    // {
    //     // return $this->hasMany(RS_Itemized::class, '');
    //     return $this->hasMany(RS_Serialized::class, 'rs_id', 'rs_id')
    //         ->whereColumn('rs_serialized.rs_no', 'rs_itemized.rs_no')
    //         ->whereColumn('rs_serialized.mcode', 'rs_itemized.mcode')
    //         ->where('rs_serialized.status', '1')
    //     ;
    // }

    public function serialized_rs()
    {
        return $this->hasMany(RS_Serialized::class, 'rs_id', 'rs_id')
            ->where('status', '1');
    }


}
