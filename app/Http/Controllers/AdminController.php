<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Image;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Auth::user() || !Auth::user()->isAdmin()) {
                abort(403, 'Access denied. Admin role required.');
            }
            return $next($request);
        });
    }

    /**
     * Display admin dashboard.
     */
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_images' => Image::count(),
            'total_comments' => Comment::count(),
            'recent_users' => User::latest()->take(5)->get(),
            'recent_images' => Image::with('user')->latest()->take(5)->get(),
        ];

        return view('admin.index', compact('stats'));
    }

    /**
     * Display users management.
     */
    public function users(Request $request)
    {
        $query = User::query();
        
        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        }
        
        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }
        
        $users = $query->withCount(['images', 'comments'])->paginate(20);
        
        return view('admin.users', compact('users'));
    }

    /**
     * Update user role.
     */
    public function updateUserRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:viewer,editor,admin'
        ]);
        
        // Prevent user from demoting themselves from admin
        if ($user->id === Auth::id() && $request->role !== 'admin') {
            return back()->withErrors(['role' => 'You cannot demote yourself from admin role.']);
        }
        
        $user->update([
            'role' => $request->role
        ]);
        
        return back()->with('success', 'User role updated successfully.');
    }

    /**
     * Display content management.
     */
    public function content(Request $request)
    {
        $query = Image::with(['user', 'comments']);
        
        if ($search = $request->input('search')) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        }
        
        $images = $query->latest()->paginate(20);
        
        return view('admin.content', compact('images'));
    }

    /**
     * Delete image (admin action).
     */
    public function deleteImage(Image $image)
    {
        // Delete image files
        Storage::disk('public')->delete('images/' . $image->filename);
        Storage::disk('public')->delete('thumbnails/' . $image->filename);
        
        $image->delete();
        
        return back()->with('success', 'Image deleted successfully.');
    }
}
