<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RS_Itemized extends Model
{
    use HasFactory;
    protected $table = 'rs_itemized';
    protected $guarded = [];



    public function serial_item(){
        return $this->hasMany(RS_Serialized::class, 'mcode', 'mcode');
    }

}
