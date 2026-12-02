<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailInventoryManagerSupply extends Model
{
    protected $table = 'b0001_supply';

    protected $fillable = ['supplier_name', 'item_name', 'last_cost', 'lead_days', 'contact_name', 'contract_until'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
