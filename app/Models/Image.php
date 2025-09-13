<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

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
     * Get the URL for the full-size image.
     */
    public function getUrlAttribute()
    {
        // For local development, try to serve from public/images first, fallback to storage
        if (app()->environment('local') && file_exists(public_path('images/' . $this->filename))) {
            return asset('images/' . $this->filename);
        }
        return asset('storage/images/' . $this->filename);
    }

    /**
     * Get the URL for the thumbnail image.
     */
    public function getThumbnailAttribute()
    {
        // For local development, try to serve from public/thumbnails first, fallback to storage
        if (app()->environment('local') && file_exists(public_path('thumbnails/' . $this->filename))) {
            return asset('thumbnails/' . $this->filename);
        }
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
