<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Update the user's AI settings.
     */
    public function updateAISettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ai_provider' => 'nullable|string|in:huggingface,openai,replicate',
            'ai_model' => 'nullable|string|max:255',
            'ai_api_key' => 'nullable|string|max:500',
        ]);

        $user = $request->user();
        
        // Only update fields that are provided
        if (isset($validated['ai_provider'])) {
            $user->ai_provider = $validated['ai_provider'];
        }
        
        if (isset($validated['ai_model'])) {
            $user->ai_model = $validated['ai_model'];
        }
        
        // Only update API key if a new one is provided
        if (!empty($validated['ai_api_key'])) {
            $user->ai_api_key = $validated['ai_api_key'];
        }

        $user->save();

        return Redirect::route('profile.edit')->with('ai-updated', true);
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
