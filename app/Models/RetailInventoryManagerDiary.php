<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailInventoryManagerDiary extends Model
{
    protected $table = 'b0001_diary';

    protected $fillable = ['entry_title', 'happened_on', 'location_name', 'attachment_ref', 'cost_impact', 'public_flag'];

    protected $casts = ['happened_on' => 'date', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
