<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Change;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BreathingApparatus extends Model
{
    
    protected $fillable = ['identifier'];

    public function changes()
    {
        return $this->hasMany(Change::class);
    }

    public function latestChange()
    {
        return $this->hasOne(Change::class)->latest();
    }

}
