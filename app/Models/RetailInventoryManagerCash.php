<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailInventoryManagerCash extends Model
{
    protected $table = 'b0001_cash';

    protected $fillable = ['money_title', 'payer_name', 'issued_on', 'reference_code', 'currency_code', 'money_note'];

    protected $casts = ['issued_on' => 'date'];
}
