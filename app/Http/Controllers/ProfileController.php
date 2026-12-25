<?php

namespace App\Http\Controllers;

use App\Helpers\ImageUploadHelper;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'unique:tbl_users,email,'.$user->id],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'img_url' => ImageUploadHelper::save($request->file('photo'), 'users', $user->img_url),
        ];

        if (! empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $user->update($data);

        ActivityLog::record('update', 'Memperbarui profil sendiri.', User::class, $user->id);

        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui.');
    }
}
