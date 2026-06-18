<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'article_id', 'parent_id', 'body', 'image'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(CommentReaction::class);
    }

    public function getLikesCountAttribute(): int
    {
        return $this->reactions()->where('is_like', true)->count();
    }

    public function getDislikesCountAttribute(): int
    {
        return $this->reactions()->where('is_like', false)->count();
    }

    public function getUserReactionAttribute(): ?string
    {
        if (!auth()->check()) {
            return null;
        }
        $reaction = $this->reactions()->where('user_id', auth()->id())->first();
        return $reaction ? ($reaction->is_like ? 'like' : 'dislike') : null;
    }
}