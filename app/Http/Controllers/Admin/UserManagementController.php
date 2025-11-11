<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User; // <-- Model User
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // <-- Untuk Hash password
use Illuminate\Validation\Rule; // <-- Untuk validasi

class UserManagementController extends Controller
{
    /**
     * Menampilkan dashboard admin (daftar user).
     * Menggantikan: admin/dashboard.php
     */
    public function index()
    {
        // Ambil semua user, urutkan berdasarkan ID
        $users = User::orderBy('id', 'asc')->get();
        
        // Tampilkan view Blade dan kirim data $users
        return view('admin.users.index', ['users' => $users]);
    }

    /**
     * Menampilkan form tambah user.
     * Menggantikan: admin/add_user.php
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Menyimpan user baru ke database.
     * Menggantikan: admin/save_user.php
     */
    public function store(Request $request)
    {
        // Validasi data yang masuk
        $request->validate([
            'username' => 'required|string|max:255|unique:users,name', // 'name' adalah kolom di db
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => ['required', Rule::in(['user', 'admin'])], // Pastikan role hanya user/admin
        ]);

        // Buat user baru
        User::create([
            'name' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password), // <-- Wajib HASH password!
            'role' => $request->role,
        ]);

        // Arahkan kembali ke dashboard admin dengan pesan sukses
        return redirect()->route('admin.dashboard')->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Menghapus user.
     * Menggantikan: admin/delete_user.php
     */
    public function destroy(string $id)
    {
        // Cari user berdasarkan ID, jika tidak ketemu akan error 404
        $user = User::findOrFail($id);
        
        // Hapus user
        $user->delete();

        // Arahkan kembali
        return redirect()->route('admin.dashboard')->with('success', 'User berhasil dihapus.');
    }
}