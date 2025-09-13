<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Store a newly created comment.
     */
    public function store(Request $request, $imageUuid)
    {
        $image = Image::where('uuid', $imageUuid)->firstOrFail();
        
        $request->validate([
            'content' => 'required|string|max:1000'
        ]);
        
        $comment = Comment::create([
            'user_id' => Auth::id(),
            'image_id' => $image->id,
            'content' => $request->input('content')
        ]);
        
        return back()->with('success', 'Comment added successfully!');
    }
    
    /**
     * Update the specified comment.
     */
    public function update(Request $request, Comment $comment)
    {
        $this->authorize('update', $comment);
        
        $request->validate([
            'content' => 'required|string|max:1000'
        ]);
        
        $comment->update([
            'content' => $request->input('content')
        ]);
        
        return back()->with('success', 'Comment updated successfully!');
    }
    
    /**
     * Remove the specified comment.
     */
    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);
        
        $comment->delete();
        
        return back()->with('success', 'Comment deleted successfully!');
    }
}
