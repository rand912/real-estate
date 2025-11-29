<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'phone',
        'password',
        'type',
        'notes',
        'address',
    ];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    
    public static function getUser() : self {
        return auth()->user();
    }

    public function isManager() {
        return ($this->type == UserTypeEnum::MANAGER->value);
    }
      public function isOwner() {
        return ($this->type == UserTypeEnum::OWNER->value);
    }
    /**
     * Get all real estates owned by this user
     */
    public function realEstates(): HasMany
    {
        return $this->hasMany(RealEstate::class);
    }
    public function feedback() {
        return $this->hasMany(Feedback::class);
    }
}
