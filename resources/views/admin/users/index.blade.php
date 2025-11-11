{{-- Ini akan menggunakan layout admin yang baru kita buat --}}
@extends('layouts.admin')

{{-- Ini mengisi bagian @yield('content') di layout admin --}}
@section('content')
    <header class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-white mb-2">
            User <span class="text-blue-400">Management</span>
        </h1>
        <p class="text-gray-400">
            Kelola semua pengguna yang terdaftar di sistem.
        </p>
    </header>

    {{-- Tampilkan pesan sukses jika ada (dari redirect) --}}
    @if(session('success'))
        <div class="bg-green-500/20 text-green-300 p-3 rounded-lg mb-6 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Versi Desktop (Tabel) --}}
    <div class="hidden md:block card rounded-xl overflow-hidden">
        <table class="min-w-full">
            <thead>
                <tr>
                    <th class="px-6 py-4 bg-gray-800/50 text-left text-xs font-medium uppercase tracking-wider">ID</th>
                    <th class="px-6 py-4 bg-gray-800/50 text-left text-xs font-medium uppercase tracking-wider">Username</th>
                    <th class="px-6 py-4 bg-gray-800/50 text-left text-xs font-medium uppercase tracking-wider">Email</th>
                    <th class="px-6 py-4 bg-gray-800/50 text-left text-xs font-medium uppercase tracking-wider">Role</th>
                    <th class="px-6 py-4 bg-gray-800/50 text-center text-xs font-medium uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700/50">
                {{-- Loop data user dari controller --}}
                @forelse($users as $user)
                    <tr class="hover:bg-gray-800/40 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap">{{ $user->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap font-medium">{{ $user->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $user->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded-full {{ $user->role == 'admin' ? 'bg-blue-500/30 text-blue-300' : 'bg-green-500/30 text-green-300' }}">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            {{-- Form Hapus (Cara Laravel yang Aman) --}}
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus user ini?');">
                                @csrf
                                @method('DELETE')
                                <button type.submit" class="text-red-400 hover:text-red-300 text-sm font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-400">Belum ada pengguna.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Versi Mobile (Card) - Tampilan responsif --}}
    <div class="md:hidden space-y-4">
        @forelse($users as $user)
            <div class="card p-4 rounded-xl">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-lg font-bold">{{ $user->name }}</p>
                        <p class="text-sm text-gray-400">ID: {{ $user->id }}</p>
                        <p class="text-sm text-gray-400">{{ $user->email }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs rounded-full {{ $user->role == 'admin' ? 'bg-blue-500/30 text-blue-300' : 'bg-green-500/30 text-green-300' }}">
                        {{ $user->role }}
                    </span>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-700/50">
                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus user ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full text-center bg-red-600/80 hover:bg-red-600 text-white py-2 rounded-lg">Hapus User</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="card p-4 rounded-xl text-center text-gray-400">
                <p>Belum ada pengguna.</p>
            </div>
        @endforelse
    </div>
@endsection