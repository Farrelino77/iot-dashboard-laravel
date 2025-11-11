<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Admin Panel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts & Styles (Vite) -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- CSS Khusus Admin (dari file lama Anda) -->
        <style>
            body {
                font-family: 'Inter', sans-serif;
                background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            }
            .card {
                background: rgba(15, 23, 42, 0.7);
                border: 1px solid rgba(74, 222, 128, 0.1);
                backdrop-filter: blur(10px);
                transition: all 0.3s ease;
            }
            .card:hover {
                transform: translateY(-3px);
                box-shadow: 0 4px 15px rgba(37, 91, 239, 0.2);
            }
            /* Style untuk link sidebar admin */
            .nav-link {
                transition: background-color 0.2s ease-in-out;
            }
            .nav-link.active {
                background: rgba(59, 130, 246, 0.2); /* Biru dengan transparansi */
                color: #60a5fa; /* Teks Biru terang */
            }
            .nav-link:not(.active):hover {
                background: rgba(255, 255, 255, 0.05);
            }
        </style>
    </head>
    <body class="min-h-screen flex items-center justify-center p-4 text-gray-100">

        <div class="w-full max-w-6xl rounded-2xl overflow-hidden flex flex-col md:flex-row shadow-xl bg-gradient-to-br from-gray-900 to-gray-800 border border-gray-700/50">
            
            {{-- Sidebar Admin (dari admin/dashboard.php) --}}
            <aside class="p-6 w-full md:w-64 flex-shrink-0 border-b md:border-b-0 md:border-r border-gray-700/50">
                <div class="flex items-center space-x-3 mb-10">
                    <div class="p-3 bg-blue-500/10 rounded-xl">
                        <i class="fas fa-user-shield text-blue-400 text-xl"></i>
                    </div>
                    <h2 class="text-xl font-bold text-white">
                        Admin<span class="text-blue-400">Panel</span>
                    </h2>
                </div>

                {{-- Navigasi Admin (Gunakan helper 'route' dan 'request') --}}
                <nav class="space-y-2">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="nav-link flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'active' : 'text-gray-300' }}">
                        <i class="fas fa-users w-5"></i>
                        <span>User Management</span>
                    </a>
                    <a href="{{ route('admin.users.create') }}" 
                       class="nav-link flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.users.create') ? 'active' : 'text-gray-300' }}">
                        <i class="fas fa-user-plus w-5"></i>
                        <span>Add User</span>
                    </a>
                    <a href="{{ route('dashboard') }}" class="nav-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        <span>Live Dashboard</span>
                    </a>
                </nav>

                {{-- Logout (Gunakan form untuk keamanan) --}}
                <form method="POST" action="{{ route('logout') }}" class="mt-10">
                    @csrf
                    <button type="submit" class="block w-full text-center text-white bg-red-600/80 hover:bg-red-600 px-4 py-2 rounded-lg">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </button>
                </form>
            </aside>

            {{-- Konten Utama (akan diisi oleh view lain) --}}
            <main class="flex-1 p-6 md:p-8 overflow-y-auto" style="height: 90vh;">
                {{-- Ini adalah "area kosong" yang akan diisi oleh halaman lain --}}
                @yield('content')
            </main>
        </div>

    </body>
</html>