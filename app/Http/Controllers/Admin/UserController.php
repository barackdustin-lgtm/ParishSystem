<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // 📄 INDEX
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    // ➕ CREATE FORM
    public function create()
    {
        return view('admin.users.create');
    }

    // 💾 STORE
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users',
            'role'  => 'required',
        ]);

        $password = Str::random(8);

        User::create([
            'name'           => $request->name,
            'email'          => $request->email,
            'role'           => $request->role,
            'password'       => Hash::make($password),
            'plain_password' => $password,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "User created. Password: $password");
    }

    // ✏️ EDIT
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // 🔄 UPDATE
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'role' => 'required',
        ]);

        $user->update([
            'name' => $request->name,
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully');
    }

    // 🗑 DELETE
    public function destroy(User $user)
    {
        $user->delete();

        return back()->with('success', 'User deleted successfully');
    }
}