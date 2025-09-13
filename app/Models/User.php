<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'ai_provider',
        'ai_model',
        'ai_api_key',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'ai_api_key',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'ai_api_key' => 'encrypted',
    ];

    public function albums()
    {
        return $this->hasMany(Album::class);
    }

    public function images()
    {
        return $this->hasMany(Image::class);
    }

    /**
     * Get all comments by this user.
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Get all likes by this user.
     */
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    /**
     * Check if user has a specific role.
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Check if user is admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is editor or admin.
     */
    public function canEdit(): bool
    {
        return in_array($this->role, ['editor', 'admin']);
    }

    /**
     * Check if user can manage users.
     */
    public function canManageUsers(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Get available AI providers
     */
    public static function getAIProviders(): array
    {
        return [
            'huggingface' => 'Hugging Face',
            'openai' => 'OpenAI DALL-E',
            'replicate' => 'Replicate',
        ];
    }

    /**
     * Get available models for the selected provider
     */
    public function getAvailableModels(): array
    {
        return match($this->ai_provider) {
            'huggingface' => [
                'black-forest-labs/FLUX.1-dev' => 'FLUX.1 Dev',
                'stabilityai/stable-diffusion-2-1' => 'Stable Diffusion 2.1',
                'runwayml/stable-diffusion-v1-5' => 'Stable Diffusion 1.5',
                'CompVis/stable-diffusion-v1-4' => 'Stable Diffusion 1.4',
            ],
            'openai' => [
                'dall-e-3' => 'DALL-E 3',
                'dall-e-2' => 'DALL-E 2',
            ],
            'replicate' => [
                'stability-ai/stable-diffusion' => 'Stable Diffusion',
                'stability-ai/sdxl' => 'SDXL',
            ],
            default => [],
        };
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($user) {
            $user->albums()->each(function ($album) {
                $album->images()->delete();
            });
            $user->albums()->delete();
            $user->images()->delete();
        });
    }
}
