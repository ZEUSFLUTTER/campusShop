<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'type',
        'price',
        'status',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'price'       => 'decimal:2',
            'views_count' => 'integer',
        ];
    }

    // ---- Scopes ----
    public function scopeActive($query)
    {
        return $query->where('status', 'publiée');
    }

    public function scopeMine($query)
    {
        return $query->where('user_id', auth()->id());
    }

    // ---- Relations ----
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function photos()
    {
        return $this->hasMany(ListingPhoto::class)->orderBy('order');
    }

    public function conversations()
    {
        return $this->hasMany(Conversation::class);
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites')
                    ->withTimestamps();
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}