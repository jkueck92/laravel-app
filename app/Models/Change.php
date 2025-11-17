<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\BreathingApparatus;
use App\Models\Vehicle;
use App\Models\User;
use App\Models\Check;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Change extends Model
{
    
    protected $fillable = [
        'breathing_apparatus_id',
        'vehicle_id',
        'used_mask_identifier', 
        'new_mask_identifier',
        'used_regulator_identifier', 
        'new_regulator_identifier',
        'used_cylinder_identifier', 
        'user_id'
    ];

    public function breathingApparatus()
    {
        return $this->belongsTo(BreathingApparatus::class);
    }
    
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function check() : HasOne
    {
        return $this->hasOne(Check::class);
    }

}

