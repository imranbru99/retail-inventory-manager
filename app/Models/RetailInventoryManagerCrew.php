<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailInventoryManagerCrew extends Model
{
    protected $table = 'b0001_crew';

    protected $fillable = ['crew_name', 'role_title', 'hourly_rate', 'hours_week', 'active_crew', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
