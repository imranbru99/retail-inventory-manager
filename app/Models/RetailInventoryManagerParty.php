<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailInventoryManagerParty extends Model
{
    protected $table = 'b0001_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'lifetime_spend', 'account_name', 'location_name'];

    protected $casts = ['lifetime_spend' => 'decimal:2'];
}
