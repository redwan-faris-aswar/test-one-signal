<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserTag extends Model
{
    protected $fillable = [
        'player_id',
        'tag_id',
        'value',
    ];

    /**
     * Get the tag associated with this user tag
     */
    public function tag(): BelongsTo
    {
        return $this->belongsTo(Tag::class);
    }

    /**
     * Get all tags for a specific player
     */
    public static function getPlayerTags(string $playerId): array
    {
        return self::where('player_id', $playerId)
            ->with('tag')
            ->get()
            ->pluck('tag')
            ->toArray();
    }

    /**
     * Assign a tag to a player
     */
    public static function assignTag(string $playerId, int $tagId, string $value = '1'): self
    {
        return self::updateOrCreate(
            ['player_id' => $playerId, 'tag_id' => $tagId],
            ['value' => $value]
        );
    }

    /**
     * Remove a tag from a player
     */
    public static function removeTag(string $playerId, int $tagId): bool
    {
        return self::where('player_id', $playerId)
            ->where('tag_id', $tagId)
            ->delete() > 0;
    }
}
