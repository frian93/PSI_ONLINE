<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Purchase Order Balance rows are sourced from the existing purchase_orders table. */
class POB extends Model
{
    protected $table = 'purchase_orders';

    protected $guarded = [];
}
