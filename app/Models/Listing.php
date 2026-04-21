<?php

namespace App\Models;

use App\Enums\ListingStatus;
use App\Enums\ListingType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Listing extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'price',
        'type',
        'status',
        'views_count',
    ];

    protected $casts = [
        'type' => ListingType::class,
        'status' => ListingStatus::class,
        'price' => 'decimal:2',
        'views_count' => 'integer',
    ];

    /**
     * Scope for Full-Text Search (PostgreSQL)
     */
    public function scopeSearch($query, string $term)
    {
        return $query->whereRaw("search_vector @@ plainto_tsquery('french', ?)", [$term])
                     ->orderByRaw("ts_rank(search_vector, plainto_tsquery('french', ?)) DESC", [$term]);
    }

    /**
     * Scope for similarity search on title (pg_trgm)
     */
    public function scopeSimilarTo($query, string $title)
    {
        return $query->whereRaw("title % ?", [$title])
                     ->orderByRaw("similarity(title, ?) DESC", [$title]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ListingPhoto::class)->orderBy('order');
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
}