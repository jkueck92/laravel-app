<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Change;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Check extends Model
{
    protected $fillable = [
        'fill_pressure',
        'pressure_test_passed',
        'warning_device_ok',
        'warning_pressure',
        'change_id',
        'user_id',
        'breathing_apparatus_id'
    ];
    
    public function changes()
    {
        return $this->hasMany(Change::class);
    }

}
