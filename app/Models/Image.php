<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class Image extends Model
{
    use HasFactory;

    // Privacy level constants
    const PRIVACY_PUBLIC = 'public';
    const PRIVACY_PRIVATE = 'private';
    const PRIVACY_DRAFT = 'draft';

    protected $fillable = [
        'uuid',
        'filename',
        'title',
        'caption',
        'mime_type',
        'width',
        'height',
        'size_bytes',
        'exif_data',
        'user_id',
        'privacy_level',
        'view_count',
        // 'album_id' kept for legacy backfill; not used for new relations
    ];

    protected $casts = [
        'exif_data' => 'array',
    ];

    /**
     * Scope to get only public images.
     */
    public function scopePublic(Builder $query): Builder
    {
        return $query->where('privacy_level', self::PRIVACY_PUBLIC);
    }

    /**
     * Scope to get images visible to a specific user.
     */
    public function scopeVisibleTo(Builder $query, ?int $userId = null): Builder
    {
        if (!$userId) {
            return $query->public();
        }

        return $query->where(function ($q) use ($userId) {
            $q->where('privacy_level', self::PRIVACY_PUBLIC)
              ->orWhere('user_id', $userId);
        });
    }

    /**
     * Check if the image is public.
     */
    public function isPublic(): bool
    {
        return $this->privacy_level === self::PRIVACY_PUBLIC;
    }

    /**
     * Check if the image is private.
     */
    public function isPrivate(): bool
    {
        return $this->privacy_level === self::PRIVACY_PRIVATE;
    }

    /**
     * Check if the image is a draft.
     */
    public function isDraft(): bool
    {
        return $this->privacy_level === self::PRIVACY_DRAFT;
    }

    /**
     * Get the privacy level display name.
     */
    public function getPrivacyDisplayAttribute(): string
    {
        return match($this->privacy_level) {
            self::PRIVACY_PUBLIC => 'Public',
            self::PRIVACY_PRIVATE => 'Private',
            self::PRIVACY_DRAFT => 'Draft',
            default => 'Unknown'
        };
    }

    /**
     * Check if a user can view metadata for this image.
     */
    public function canViewMetadata(?int $userId = null): bool
    {
        if (!$userId) {
            return false;
        }
        
        // Only the owner can view metadata
        return $this->user_id === $userId;
    }

    /**
     * Get the available privacy levels.
     */
    public static function getPrivacyLevels(): array
    {
        return [
            self::PRIVACY_PUBLIC => 'Public - Visible to everyone',
            self::PRIVACY_PRIVATE => 'Private - Only visible to you',
            self::PRIVACY_DRAFT => 'Draft - Hidden from public gallery'
        ];
    }

    /**
     * Image belongs to a user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Image belongs to an album.
     */
    public function albums()
    {
        return $this->belongsToMany(Album::class, 'album_image')->withTimestamps();
    }

    /**
     * Image has many comments.
     */
    public function comments()
    {
        return $this->hasMany(Comment::class)->with('user')->latest();
    }

    /**
     * Image has many likes.
     */
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    /**
     * Get the total number of likes for this image.
     */
    public function getLikesCountAttribute()
    {
        return $this->likes()->count();
    }

    /**
     * Check if the current user has liked this image.
     * @param int|null $userId
     * @return bool
     */
    public function isLikedByUser($userId = null)
    {
        /** @var \Illuminate\Contracts\Auth\Authenticatable|null $user */
        $user = Auth::user();
        $userId = $userId ?? ($user ? $user->getAuthIdentifier() : null);
        
        if (!$userId) {
            return false;
        }
        
        return $this->likes()->where('user_id', $userId)->exists();
    }

    /**
     * Get the total number of comments for this image.
     */
    public function getCommentsCountAttribute()
    {
        return $this->comments()->count();
    }

    /**
     * Get the URL for the full-size image.
     */
    public function getUrlAttribute()
    {
        // Try to serve from public/images first (for all environments)
        if (file_exists(public_path('images/' . $this->filename))) {
            return asset('images/' . $this->filename);
        }
        // Fallback to storage (symlinked)
        return asset('storage/images/' . $this->filename);
    }

    /**
     * Get the URL for the thumbnail image.
     */
    public function getThumbnailAttribute()
    {
        // Try to serve from public/thumbnails first (for all environments)
        if (file_exists(public_path('thumbnails/' . $this->filename))) {
            return asset('thumbnails/' . $this->filename);
        }
        // Fallback to storage (symlinked)
        return asset('storage/thumbnails/' . $this->filename);
    }

    /**
     * Boot method to automatically generate UUID on creating.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($image) {
            if (empty($image->uuid)) {
                $image->uuid = \Illuminate\Support\Str::uuid()->toString();
            }
        });
    }
}
