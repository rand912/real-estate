<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeRealEstatesa extends Model
{
    protected $fillable = [
        'name'
    ];


    /**
     * Get all real estates of this type
     */
    public function realEstates(): HasMany
    {
        return $this->hasMany(RealEstate::class, 'property_type_id');
    }
}
