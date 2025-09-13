<?php

namespace App\Policies;

use App\Models\Image;
use App\Models\User;

class ImagePolicy
{
    /**
     * Determine whether the user can view any images.
     */
    public function viewAny(User $user): bool
    {
        return true; // All authenticated users can view public images
    }

    /**
     * Determine whether the user can view the image.
     */
    public function view(?User $user, Image $image): bool
    {
        // Public images can be viewed by anyone
        if ($image->privacy_level === 'public') {
            return true;
        }
        
        // Private and draft images can only be viewed by the owner or admin/editor
        if (!$user) {
            return false;
        }
        
        return $image->user_id === $user->id || $user->canEdit();
    }

    /**
     * Determine whether the user can view metadata for the image.
     */
    public function viewMetadata(?User $user, Image $image): bool
    {
        // Only the image owner can view metadata (EXIF data, file details)
        if (!$user) {
            return false;
        }
        
        return $image->user_id === $user->id;
    }

    /**
     * Determine whether the user can create images.
     */
    public function create(User $user): bool
    {
        return true; // All authenticated users can create images
    }

    /**
     * Determine whether the user can update the image.
     */
    public function update(User $user, Image $image): bool
    {
        return $image->user_id === $user->id || $user->canEdit();
    }

    /**
     * Determine whether the user can delete the image.
     */
    public function delete(User $user, Image $image): bool
    {
        return $image->user_id === $user->id || $user->canEdit();
    }

    /**
     * Determine whether the user can manage the image (legacy method).
     */
    public function manage(User $user, Image $image): bool
    {
        return $this->update($user, $image);
    }
}


