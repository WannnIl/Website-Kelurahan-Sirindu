<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function edit()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        return view('admin.account.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        
        $rules = [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ];

        // If user provided a password, validate it
        if ($request->filled('password')) {
            $rules['password'] = 'required|string|min:8|confirmed';
        }

        $validatedData = $request->validate($rules);

        $updateData = [
            'name' => $validatedData['name'],
            'username' => $validatedData['username'],
        ];

        if ($request->filled('password')) {
            $updateData['password'] = \Illuminate\Support\Facades\Hash::make($validatedData['password']);
        }

        if ($request->hasFile('photo')) {
            if ($user->photo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->photo);
            }
            $updateData['photo'] = $request->file('photo')->store('avatars', 'public');
        } elseif ($request->input('delete_photo') == '1') {
            if ($user->photo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->photo);
            }
            $updateData['photo'] = null;
        }

        /** @var \App\Models\User $user */
        $user->update($updateData);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui');
    }
}
