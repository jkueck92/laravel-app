<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Change;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    
    protected $fillable = ['description', 'license_plate'];
    
    public function changes()
    {
        return $this->hasMany(Change::class);
    }


}
