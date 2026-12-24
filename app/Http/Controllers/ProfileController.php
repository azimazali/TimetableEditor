<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Show the authenticated user's own profile settings form.
     */
    public function edit(Request $request)
    {
        $user = $request->user()->load('group');

        return view('profile.edit', compact('user'));
    }

    /**
     * Update the authenticated user's own profile settings.
     *
     * Students and lecturers may only update their profile picture and password.
     * Only administrators may edit name and email.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rules = [
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'remove_profile_picture' => 'nullable|boolean',
            'current_password' => 'nullable|required_with:password|current_password',
            'password' => 'nullable|string|min:8|confirmed',
        ];

        if ($user->isAdmin()) {
            $rules['name'] = 'required|string|max:255';
            $rules['email'] = [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ];
        }

        $validated = $request->validate($rules);

        $data = [];

        // Only admins can change their name and email
        if ($user->isAdmin()) {
            $data['name'] = $validated['name'];
            $data['email'] = $validated['email'];
        }

        // Profile picture upload or removal (allowed for all roles)
        if ($request->hasFile('profile_picture')) {
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            $data['profile_picture'] = $request->file('profile_picture')->store('profile-pictures', 'public');
        } elseif ($request->boolean('remove_profile_picture') && $user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
            $data['profile_picture'] = null;
        }

        // Password update (allowed for all roles)
        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        if (!empty($data)) {
            $user->update($data);
        }

        return redirect()->route('profile.edit')
            ->with('success', 'Profile updated successfully.');
    }
}
