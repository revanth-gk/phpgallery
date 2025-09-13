<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Services\ImageService;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        // Show public images from all users (Pinterest-style) or user's own images based on view parameter
        $view = $request->input('view', 'public'); // 'public' or 'mine'
        
        if ($view === 'mine' && Auth::check()) {
            // Show all user's images (including private and draft)
            $query = Image::with(['user', 'albums', 'likes'])->where('user_id', Auth::id())->latest();
        } else {
            // Show only public images for the public gallery
            $query = Image::with(['user', 'albums', 'likes'])
                         ->public()
                         ->latest();
        }

        if ($search = $request->input('search')) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('caption', 'like', "%{$search}%");
        }

        if ($albumId = $request->input('album_id')) {
            $query->whereHas('albums', function ($q) use ($albumId) {
                $q->where('albums.id', $albumId);
            });
        }

        $images = $query->paginate(24);
        
        // Only show user's albums when viewing 'mine'
        $albums = [];
        if ($view === 'mine' && Auth::check()) {
            $albums = Album::where('user_id', Auth::id())->withCount('images')->get();
        }

        return view('gallery.index', compact('images', 'albums', 'view'));
    }

    public function show(string $uuid)
    {
        $image = Image::with(['user', 'albums', 'comments.user', 'likes'])->where('uuid', $uuid)->firstOrFail();
        
        // Check if user can view this image
        $this->authorize('view', $image);
        
        return view('gallery.show', compact('image'));
    }

    public function upload()
    {
        $albums = Album::where('user_id', Auth::id())->orderBy('name')->get();
        return view('gallery.upload', compact('albums'));
    }

    public function store(Request $request, ImageService $imageService)
    {
        $request->validate([
            'images.*' => 'required|image|max:5120',
            'album_ids' => 'array',
            'album_ids.*' => 'integer|exists:albums,id',
            'privacy_level' => 'required|in:public,private,draft',
        ]);

        $albumIds = collect($request->input('album_ids', []))
            ->filter()
            ->unique()
            ->values();
        if ($albumIds->isNotEmpty()) {
            $ownedCount = Album::where('user_id', Auth::id())->whereIn('id', $albumIds)->count();
            abort_unless($ownedCount === $albumIds->count(), 403);
        }

        $privacyLevel = $request->input('privacy_level', 'public');

        foreach ($request->file('images') as $file) {
            $imageService->uploadImage($file, $albumIds->all(), $privacyLevel);
        }

        return redirect()->route('gallery.index')->with('success', 'Images uploaded successfully.');
    }

    public function rename(Request $request, string $uuid)
    {
        $request->validate([
            'new_title' => 'nullable|string|max:255',
            'album_ids' => 'array',
            'album_ids.*' => 'integer|exists:albums,id',
            'privacy_level' => 'nullable|in:public,private,draft',
        ]);

        $image = Image::where('uuid', $uuid)->firstOrFail();
        $this->authorize('manage', $image);

        $updated = false;

        if ($request->filled('new_title') && $request->new_title !== $image->title) {
            $image->title = $request->new_title;
            $updated = true;
        }

        if ($request->filled('privacy_level') && $request->privacy_level !== $image->privacy_level) {
            $image->privacy_level = $request->privacy_level;
            $updated = true;
        }

        if ($request->has('album_ids')) {
            $albumIds = collect($request->input('album_ids', []))->filter()->unique();
            if ($albumIds->isNotEmpty()) {
                $ownedCount = Album::where('user_id', Auth::id())->whereIn('id', $albumIds)->count();
                abort_unless($ownedCount === $albumIds->count(), 403);
            }
            $image->albums()->sync($albumIds->all());
            $updated = true;
        }

        if ($updated) {
            $image->save();
        }

        return redirect()->route('gallery.show', $uuid)->with('success', 'Image updated successfully.');
    }

    public function destroy(string $uuid)
    {
        $image = Image::where('uuid', $uuid)->firstOrFail();
        $this->authorize('delete', $image);

        // Delete image and thumbnail files
        Storage::disk('public')->delete('images/' . $image->filename);
        Storage::disk('public')->delete('thumbnails/' . $image->filename);

        $image->delete();

        return redirect()->route('gallery.index')->with('success', 'Image deleted successfully.');
    }
}
