<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Ipakita ang profile page
    public function show()
    {
        $user = auth()->user();
        return view('profile.show', compact('user'));
    }

    // I-update ang profile
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'gender' => 'required|string',
            'dob' => 'required|date',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // ✅ Update profile picture
        if ($request->hasFile('profile_picture')) {
            // burahin ang luma kung meron
            if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            $path = $request->file('profile_picture')->store('profile_pictures', ['disk' => 'public']);
            $user->profile_picture = $path;
        }


        // ✅ Update basic info
        $user->name = $request->name;
        $user->email = $request->email;
        $user->gender = $request->gender;
        $user->dob = $request->dob;

        // ✅ Only update password if filled
        if (!empty($request->password)) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with([
            'success' => 'Profile updated successfully!',
            'open_profile_modal' => true
        ]);
    }
}
