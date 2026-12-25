<?php

namespace App\Http\Controllers;

use App\Helpers\ImageUploadHelper;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('archived', 0)->latest();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && in_array($request->role, ['admin', 'teacher', 'student'], true)) {
            $query->where('role', $request->role);
        }

        $users = $query->paginate(15)->withQueryString();

        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'username' => 'required|string|max:50|unique:tbl_users,username',
            'email' => 'required|email|unique:tbl_users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,teacher,student',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imgUrl = ImageUploadHelper::save($request->file('photo'), 'users');

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'img_url' => $imgUrl,
        ]);

        ActivityLog::record('create', "Menambahkan pengguna: {$user->username}", User::class, $user->id);

        return redirect()->route('users.index')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'username' => 'required|string|max:50|unique:tbl_users,username,'.$user->id,
            'email' => 'required|email|unique:tbl_users,email,'.$user->id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:admin,teacher,student',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $data['img_url'] = ImageUploadHelper::save($request->file('photo'), 'users', $user->img_url);

        $user->update($data);

        ActivityLog::record('update', "Memperbarui pengguna: {$user->username}", User::class, $user->id);

        return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'Anda tidak dapat menghapus akun Anda sendiri.']);
        }

        $user->update(['archived' => 1]);

        ActivityLog::record('archive', "Mengarsipkan pengguna: {$user->username}", User::class, $user->id);

        return redirect()->route('users.index')->with('success', 'Data pengguna berhasil dihapus.');
    }
}
