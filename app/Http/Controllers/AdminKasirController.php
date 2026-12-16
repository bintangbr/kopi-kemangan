<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminKasirController extends Controller
{
    public function index()
    {
        $kasirs = User::where('role', 'kasir')->latest()->get();
        return view('admin.kasir.index', compact('kasirs'));
    }

    public function create()
    {
        return view('admin.kasir.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => 'required|min:3|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => 'kasir',
            'password' => $request->password,
        ]);

        return redirect()->route('admin-kasirs.index')->with(['success' => 'Data Berhasil Dibuat']);
    }

    public function edit(User $admin_kasir)
    {
        abort_unless($admin_kasir->role === 'kasir', 404);

        return view('admin.kasir.edit', ['kasir' => $admin_kasir]);
    }

    public function update(Request $request, User $admin_kasir): RedirectResponse
    {
        abort_unless($admin_kasir->role === 'kasir', 404);

        $request->validate([
            'name'     => 'required|min:3|max:100',
            'email'    => ['required', 'email', Rule::unique('users', 'email')->ignore($admin_kasir->id)],
            'password' => 'nullable|min:8',
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $admin_kasir->update($data);

        return redirect()->route('admin-kasirs.index')->with(['success' => 'Data Berhasil Diubah']);
    }

    public function destroy(User $admin_kasir): RedirectResponse
    {
        abort_unless($admin_kasir->role === 'kasir', 404);

        $admin_kasir->delete();

        return redirect()->route('admin-kasirs.index')->with(['success' => 'Data Berhasil Dihapus']);
    }
}
