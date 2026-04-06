<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $user = new User;
        return view('admin.users.form', compact('user'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:150',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|min:8|confirmed',
            'role'                  => 'required|in:superadmin,user',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        User::create($validated);

        return response()->json([
            'message'  => 'User berhasil ditambahkan.',
            'redirect' => route('users.index'),
        ]);
    }

    public function edit(User $user)
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:150',
            'email'                 => "required|email|unique:users,email,{$user->id}",
            'role'                  => 'required|in:superadmin,user',
            'password'              => 'nullable|min:8|confirmed',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);

        return response()->json([
            'message'  => 'User berhasil diperbarui.',
            'redirect' => route('users.index'),
        ]);
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return response()->json(['message' => 'Tidak bisa menghapus akun yang sedang digunakan.'], 422);
        }

        $user->delete();

        return response()->json([
            'message'  => 'User berhasil dihapus.',
            'redirect' => route('users.index'),
        ]);
    }

    public function toggleStatus(User $user)
    {
        if ($user->id === auth()->id()) {
            return response()->json(['message' => 'Tidak bisa menonaktifkan akun sendiri.'], 422);
        }

        $user->update(['is_active' => ! $user->is_active]);
        $label = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return response()->json([
            'message' => "Akun {$user->name} berhasil {$label}.",
        ]);
    }
}
