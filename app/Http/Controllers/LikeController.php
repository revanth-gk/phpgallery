<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    /**
     * Toggle like status for an image.
     */
    public function toggle($imageUuid)
    {
        $image = Image::where('uuid', $imageUuid)->firstOrFail();
        $userId = Auth::id();
        
        $existingLike = Like::where('user_id', $userId)
                           ->where('image_id', $image->id)
                           ->first();
        
        if ($existingLike) {
            // Unlike
            $existingLike->delete();
            $liked = false;
            $message = 'Image unliked!';
        } else {
            // Like
            Like::create([
                'user_id' => $userId,
                'image_id' => $image->id
            ]);
            $liked = true;
            $message = 'Image liked!';
        }
        
        // Return JSON response for AJAX requests
        if (request()->wantsJson()) {
            return response()->json([
                'liked' => $liked,
                'likesCount' => $image->likes()->count(),
                'message' => $message
            ]);
        }
        
        return back()->with('success', $message);
    }
}
