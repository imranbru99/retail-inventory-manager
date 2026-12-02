<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailInventoryManagerRecord extends Model
{
    protected $table = 'b0001_record';

    protected $fillable = ['sku_code', 'bin_code', 'on_hand', 'reorder_at', 'unit_cost', 'expiry_on'];

    protected $casts = ['unit_cost' => 'decimal:2', 'expiry_on' => 'date'];
}
