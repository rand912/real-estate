<?php

namespace App\Models;

use App\Enums\RealEstatePurposeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RealEstate extends Model
{
    use HasFactory, SaveImage;
    
    protected $fillable = [
        'title',
        'description',
        'property_type_id',
        'purpose',
        'price',
        'area',
        'is_featured',
        'contact_phone',
        'image',
        'user_id',
        'address_id',
    ];

    protected $casts = [
        'purpose' => RealEstatePurposeEnum::class,
    ];

    /**
     * Get the user who owns this real estate
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the property type of this real estate
     */
    public function propertyType(): BelongsTo
    {
        return $this->belongsTo(TypeRealEstatesa::class, 'property_type_id');
    }

    /**
     * Get the address of this real estate
     */
    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class, 'address_id');
    }
}
