<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
    'name',
    'matricule',
    'first_name',
    'last_name',
    'pseudo',
    'email',
    'password',
    'role',
    'school',
    'filiere',
    'lpi',
    'preferences',
    'is_active',
    'banned_until',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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
            'preferences' => 'array',
            'is_active' => 'boolean',
            'banned_until' => 'datetime',
            'role' => \App\Enums\UserRole::class,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function student()
    {
        return $this->belongsTo(Student::class, 'matricule', 'matricule');
    }

    public function listings()
    {
        return $this->hasMany(Listing::class);
    }

    public function buyConversations()
    {
        return $this->hasMany(Conversation::class, 'buyer_id');
    }

    public function sellConversations()
    {
        return $this->hasMany(Conversation::class, 'seller_id');
    }

    public function favorites()
    {
        return $this->belongsToMany(Listing::class, 'favorites')
                    ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isActive(): bool
    {
        return $this->is_active && !$this->isBanned();
    }

    public function isModerator(): bool
    {
        return $this->role === \App\Enums\UserRole::MODERATEUR;
    }

    public function isBanned(): bool
    {
        return $this->banned_until && now()->lessThan($this->banned_until);
    }
}
