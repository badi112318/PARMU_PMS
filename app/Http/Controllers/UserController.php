<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users.UserManagement', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'gender' => 'required|string',
            'dob' => 'required|date',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,jfif|max:8192',
        ]);

        $profile_picture_path = null;
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');

            if ($file->isValid()) {
                $filename = time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('profile_pictures'), $filename);
                $profile_picture_path = 'profile_pictures/' . $filename;
            } else {
                return back()->withErrors(['profile_picture' => 'The profile picture failed to upload.']);
            }
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'plain_password' => $request->password, // optional, for debugging only
            'password' => Hash::make($request->password),
            'gender' => $request->gender,
            'dob' => $request->dob,
            'profile_picture' => $profile_picture_path,
        ]);

        // ✅ Redirect to /login with success message
        return redirect()->route('users.index')->with('success', 'Registration successful! You can now log in.');
    }




    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'gender' => 'required|string',
            'dob' => 'required|date',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        $profile_picture_path = $user->profile_picture;
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('profile_pictures'), $filename);
            $profile_picture_path = 'profile_pictures/' . $filename;
        }

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'gender' => $request->gender,
            'dob' => $request->dob,
            'profile_picture' => $profile_picture_path,
        ];

        // kung nakabutang na anf bag-o nga password, update sad ang plain_password at hashed password
        if ($request->filled('password')) {
            $updateData['plain_password'] = $request->password;
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function bulkDelete(Request $request)
    {
        $ids = explode(',', $request->ids);

        if (!empty($ids)) {
            User::whereIn('id', $ids)->delete();
            return redirect()->route('users.index')->with('success', 'Selected users deleted successfully.');
        }

        return redirect()->route('users.index')->with('error', 'No users selected.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
