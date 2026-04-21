<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModerationLog extends Model
{
    protected $fillable = ['moderator_id', 'target_type', 'target_id', 'action', 'note'];

    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderator_id');
    }

    /**
     * BelongsTo relationship — loads the Listing when target_type = 'listing'.
     * We do NOT add a where() on the listings table because that column lives on moderation_logs.
     */
    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class, 'target_id');
    }

    /**
     * BelongsTo relationship — loads the User when target_type = 'user'.
     */
    public function targetUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'target_id');
    }

    /**
     * Accessor: returns the listing only if target_type is 'listing', otherwise null.
     */
    public function getResolvedListingAttribute(): ?Listing
    {
        return $this->target_type === 'listing' ? $this->listing : null;
    }

    /**
     * Accessor: returns the user only if target_type is 'user', otherwise null.
     */
    public function getResolvedTargetUserAttribute(): ?User
    {
        return $this->target_type === 'user' ? $this->targetUser : null;
    }
}
