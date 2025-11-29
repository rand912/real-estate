<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Addres extends Model
{
    
      protected $fillable = [
        'name',
    ];

    /**
     * Get all real estates in this address
     */
    public function realEstates(): HasMany
    {
        return $this->hasMany(RealEstate::class, 'address_id');
    }
}
