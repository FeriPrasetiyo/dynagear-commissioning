<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    // Menampilkan Daftar User
    public function index()
    {
        $users = User::with('company')->latest()->paginate(10);
        return view('users.index', compact('users'));
    }

    // Tampilkan Form Tambah User
    public function create()
    {
        $companies = Company::all();
        return view('users.create', compact('companies'));
    }

    // Simpan User Baru
    public function store(Request $request)
    {
        $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
            'password'   => ['required', Rules\Password::defaults()],
            'role'       => ['required', 'in:admin,user'],
            'company_id' => ['nullable', 'exists:companies,id'],
        ]);

        User::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => $request->role,
            'company_id' => $request->role === 'user' ? $request->company_id : null, // Admin tidak terikat perusahaan khusus
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan!');
    }

    // Tampilkan Form Edit User
    public function edit(User $user)
    {
        $companies = Company::all();
        return view('users.edit', compact('user', 'companies'));
    }

    // Simpan Perubahan User
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role'       => ['required', 'in:admin,user'],
            'company_id' => ['nullable', 'exists:companies,id'],
        ]);

        $data = [
            'name'       => $request->name,
            'email'      => $request->email,
            'role'       => $request->role,
            'company_id' => $request->role === 'user' ? $request->company_id : null,
        ];

        if ($request->filled('password')) {
            $request->validate([
                'password' => ['required', Rules\Password::defaults()],
            ]);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Data user berhasil diperbarui!');
    }

    // Hapus User
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus!');
    }
}