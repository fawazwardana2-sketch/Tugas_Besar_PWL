<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EquipLend - Sistem Peminjaman Barang')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-900 antialiased">
    @php
        $user = auth()->user();
        $role = strtolower($user->role ?? 'peminjam');
        $isAdmin = $role === 'admin';
        $roleLabel = $isAdmin ? 'Admin' : 'Peminjam';
        $dashboardRoute = $isAdmin ? route('admin.dashboard') : route('dashboard');
    @endphp

    <div class="min-h-screen flex">
        <!-- Sidebar Kiri -->
        <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between shrink-0">
            <div>
                <!-- Brand Logo -->
                <div class="h-16 px-6 flex items-center gap-3 border-b border-slate-200">
                    <div class="w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center font-bold text-sm">
                        EL
                    </div>
                    <div>
                        <span class="font-bold text-base text-slate-900 block leading-tight">EquipLend</span>
                        <span class="text-[11px] text-slate-500 block">
                            {{ $isAdmin ? 'Panel Pengelola Aset' : 'Portal Peminjam' }}
                        </span>
                    </div>
                </div>

                <!-- Menu Navigasi Berdasarkan Role -->
                <nav class="p-4 space-y-1">
                    @if ($isAdmin)
                        <p class="px-3.5 pt-1 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            Menu Administrator
                        </p>

                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <span>Dashboard Inventaris</span>
                        </a>

                        <a href="{{ route('admin.barang') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.barang*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <span>Kelola Data Barang</span>
                        </a>

                        <a href="{{ route('admin.peminjaman') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.peminjaman*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <span>Pengelolaan Peminjaman</span>
                        </a>
                    @else
                        <p class="px-3.5 pt-1 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            Menu Peminjam
                        </p>

                        <a href="{{ route('dashboard') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <span>Dashboard Peminjam</span>
                        </a>

                        <a href="{{ route('peminjaman') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('peminjaman*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <span>Pinjam &amp; Riwayat Barang</span>
                        </a>
                    @endif

                    <div class="pt-3 mt-3 border-t border-slate-100 space-y-1">
                        <a href="{{ route('profile') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('profile', 'pengaturan') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <span>Profil Akun</span>
                        </a>

                        <a href="{{ route('about') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('about') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <span>About Us</span>
                        </a>
                    </div>
                </nav>
            </div>

            <!-- Info Pengguna & Tombol Logout -->
            <div class="p-4 border-t border-slate-200 space-y-3">
                <div class="flex items-center gap-3 px-2">
                    <div class="w-9 h-9 rounded-full bg-slate-200 text-slate-700 font-semibold text-sm flex items-center justify-center uppercase shrink-0">
                        {{ substr($user->name ?? 'U', 0, 1) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-800 truncate">{{ $user->name ?? 'Pengguna' }}</p>
                        <p class="text-xs text-slate-500">{{ $roleLabel }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-3.5 py-2.5 text-sm font-semibold text-red-600 bg-red-50 hover:bg-red-100 rounded-xl transition cursor-pointer">
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Area Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between">
                <h2 class="text-base font-semibold text-slate-800">
                    @yield('header', 'EquipLend')
                </h2>

                <div class="flex items-center gap-3">
                    <span class="text-sm text-slate-600">
                        Halo, <strong class="text-slate-900">{{ $user->name ?? 'Pengguna' }}</strong>
                    </span>
                    <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $isAdmin ? 'bg-amber-100 text-amber-800' : 'bg-indigo-50 text-indigo-700' }}">
                        {{ $roleLabel }}
                    </span>
                </div>
            </header>

            <main class="flex-1 p-6">
                @if (session('success'))
                    <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>