@extends('layouts.admin')

@section('content')
    <header class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-white mb-2">
            Tambah <span class="text-blue-400">User Baru</span>
        </h1>
        <p class="text-gray-400">
            Buat akun baru untuk user atau admin.
        </p>
    </header>

    {{-- Tampilkan Error Validasi jika ada --}}
    @if ($errors->any())
        <div class="bg-red-500/20 text-red-300 p-4 rounded-lg mb-6 space-y-2 text-sm">
            <p class="font-semibold">Oops! Ada yang salah:</p>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card rounded-xl p-6 md:p-8">
        {{-- Arahkan form ke rute 'admin.users.store' menggunakan method POST --}}
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-6">
            {{-- WAJIB ADA di setiap form Laravel untuk keamanan --}}
            @csrf

            <div>
                <label for="username" class="block text-sm font-medium text-gray-300 mb-2">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username" 
                       class="w-full p-3 rounded-lg bg-slate-800/50 border border-gray-700 placeholder-gray-500 focus:ring-2 focus:ring-blue-500" 
                       required value="{{ old('username') }}">
            </div>
            
            <div>
                <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                <input type="email" id="email" name="email" placeholder="Masukkan email" 
                       class="w-full p-3 rounded-lg bg-slate-800/50 border border-gray-700 placeholder-gray-500 focus:ring-2 focus:ring-blue-500" 
                       required value="{{ old('email') }}">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password (min. 8 karakter)" 
                       class="w-full p-3 rounded-lg bg-slate-800/50 border border-gray-700 placeholder-gray-500 focus:ring-2 focus:ring-blue-500" 
                       required>
            </div>

            <div>
                <label for="role" class="block text-sm font-medium text-gray-300 mb-2">Role</label>
                <select id="role" name="role" 
                        class="w-full p-3 rounded-lg bg-slate-800/50 border border-gray-700 focus:ring-2 focus:ring-blue-500">
                    <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <div class="pt-4">
                <button type="submit" name="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-lg font-bold transition duration-300">
                    <i class="fas fa-plus-circle mr-2"></i>
                    Tambah User
                </button>
            </div>
        </form>
    </div>
@endsection