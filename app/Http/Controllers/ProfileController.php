<?php

namespace App\Http\Controllers;

use App\Models\User; // Tambahkan ini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
        ]);

        // Get the user model instance dari database
        $userModel = User::findOrFail($user->id);

        $userModel->name = $request->name;
        $userModel->email = $request->email;

        if ($request->filled('current_password')) {
            if (!Hash::check($request->current_password, $userModel->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini salah.']);
            }
            $userModel->password = Hash::make($request->new_password);
        }

        $userModel->save();

        return redirect()->route('profile')->with('success', 'Profile berhasil diupdate.');
    }
}