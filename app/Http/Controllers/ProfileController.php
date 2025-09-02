<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function profileView()
    {
        return view('profile');
    }

    public function update(Request $request)
    {
        // Validate the request
        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user = User::find(Auth::id());

        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }

        // Update the name
        $user->name = $request->input('name');

        // Update password if provided
        if ($request->filled('password')) {
            $user->password = Hash::make($request->input('password'));
        }

        // Attempt to save the user
        try {
            $user->save();
        } catch (\Exception $e) {
            // Return error if saving fails
            return redirect()->back()->with('error', 'Failed to update profile: ' . $e->getMessage());
        }

        // Return success message
        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    public function updateProfilePicture(Request $request)
    {
        // Validate the profile picture
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = User::find(Auth::id());

        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }

        if ($request->hasFile('profile_picture')) {
            if ($user->profile_picture && Storage::exists('public/' . $user->profile_picture)) {
                Storage::delete('public/' . $user->profile_picture);
            }

            $imagePath = $request->file('profile_picture')->store('profile_pictures', 'public');
            $user->profile_picture = $imagePath;
        }

        try {
            $user->save();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update profile picture: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Profile picture updated successfully!');
    }
}
