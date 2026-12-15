<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EquipLend — Sistem Peminjaman Barang')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-blue-600 selection:text-white">

    <!-- Global Toast Notification (Umpan Balik Interaktif) -->
    <div id="global-toast" class="fixed bottom-6 right-6 z-50 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none">
        <div class="bg-slate-900 text-white px-4 py-3 rounded-xl shadow-xl border border-slate-700 flex items-center gap-3 text-sm font-medium">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
            <span id="global-toast-text">Aksi berhasil dilakukan!</span>
        </div>
    </div>

    <div class="min-h-screen flex">
        <!-- Sidebar Navigasi Desktop -->
        <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:fixed lg:inset-y-0 bg-white border-r border-slate-200/90 z-30">
            <!-- Brand Logo -->
            <div class="h-16 px-6 flex items-center gap-3 border-b border-slate-100">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-extrabold text-sm flex items-center justify-center shadow-md shadow-blue-600/20">
                    EL
                </div>
                <div>
                    <span class="font-bold text-lg tracking-tight text-slate-900 block leading-none">EquipLend</span>
                    <span class="text-[11px] font-mono text-slate-400">Kelompok 3 • UNJANI</span>
                </div>
            </div>

            <!-- Menu Navigasi -->
            <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
                <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Menu Utama</p>

                @auth
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600 border border-blue-100 shadow-xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Dashboard
                </a>

                <a href="{{ route('items.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('items.*') ? 'bg-blue-50 text-blue-600 border border-blue-100 shadow-xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    Data Barang
                </a>

                <a href="{{ route('peminjaman.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('peminjaman.*') ? 'bg-blue-50 text-blue-600 border border-blue-100 shadow-xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    Pengelolaan Peminjaman
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('profile.*') ? 'bg-blue-50 text-blue-600 border border-blue-100 shadow-xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Profil Saya
                </a>
                @endauth

                <a href="{{ route('about') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('about') ? 'bg-blue-50 text-blue-600 border border-blue-100 shadow-xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    About Us
                </a>

                <div class="pt-4">
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Autentikasi</p>
                    @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:bg-rose-50 hover:text-rose-600 transition-all cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Logout
                        </button>
                    </form>
                    @else
                    <a href="{{ route('login') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:bg-blue-50 hover:text-blue-600 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                        Login Sistem
                    </a>
                    @endauth
                </div>
            </nav>

            <!-- Active User Card di Bawah Sidebar -->
            <div class="p-4 border-t border-slate-100">
                @auth
                @php
                    $initials = collect(explode(' ', Auth::user()->name))->filter()->take(3)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
                @endphp
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/80 hover:border-blue-300 transition-colors">
                    <div class="w-9 h-9 rounded-lg bg-indigo-600 text-white font-bold text-xs flex items-center justify-center shrink-0">
                        {{ $initials ?: 'EL' }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-slate-900 truncate">{{ Auth::user()->name }}</p>
                        <p class="text-[11px] text-slate-500 truncate">{{ ucfirst(Auth::user()->role) }}{{ Auth::user()->nim ? ' • ' . Auth::user()->nim : '' }}</p>
                    </div>
                </a>
                @else
                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div class="w-9 h-9 rounded-lg bg-slate-400 text-white font-bold text-xs flex items-center justify-center shrink-0">
                        EL
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-slate-900 truncate">Tamu / Belum Login</p>
                        <p class="text-[11px] text-slate-500 truncate">Silakan masuk ke akun</p>
                    </div>
                </div>
                @endauth
            </div>
        </aside>

        <!-- Area Konten Kanan -->
        <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
            <!-- Glassmorphism Top Navbar -->
            <header class="sticky top-0 z-20 h-16 backdrop-blur-md bg-white/80 border-b border-slate-200/80 px-4 sm:px-8 flex items-center justify-between">
                <div class="flex items-center gap-2 overflow-x-auto">
                    <!-- Menu Mobile Sederhana -->
                    <div class="flex lg:hidden items-center gap-1.5">
                        @auth
                        <a href="{{ route('dashboard') }}" class="text-xs font-semibold px-2.5 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600' : 'text-slate-600' }}">Dashboard</a>
                        <a href="{{ route('items.index') }}" class="text-xs font-semibold px-2.5 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('items.*') ? 'bg-blue-50 text-blue-600' : 'text-slate-600' }}">Barang</a>
                        <a href="{{ route('peminjaman.index') }}" class="text-xs font-semibold px-2.5 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('peminjaman.*') ? 'bg-blue-50 text-blue-600' : 'text-slate-600' }}">Peminjaman</a>
                        <a href="{{ route('profile.edit') }}" class="text-xs font-semibold px-2.5 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('profile.*') ? 'bg-blue-50 text-blue-600' : 'text-slate-600' }}">Profil</a>
                        @endauth
                        <a href="{{ route('about') }}" class="text-xs font-semibold px-2.5 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('about') ? 'bg-blue-50 text-blue-600' : 'text-slate-600' }}">About Us</a>
                    </div>
                    <span class="hidden lg:inline-block text-sm font-medium text-slate-500">
                        @yield('breadcrumb', 'Sistem Peminjaman Barang & Peralatan')
                    </span>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    @auth
                    <span class="hidden sm:inline-flex items-center gap-1.5 text-xs font-mono {{ Auth::user()->role === 'admin' ? 'text-indigo-700 bg-indigo-50 border-indigo-200' : 'text-emerald-700 bg-emerald-50 border-emerald-200' }} border px-2.5 py-1 rounded-full">
                        <span class="w-1.5 h-1.5 rounded-full {{ Auth::user()->role === 'admin' ? 'bg-indigo-500' : 'bg-emerald-500' }}"></span>
                        {{ strtoupper(Auth::user()->role) }}
                    </span>
                    @endauth
                </div>
            </header>

            <!-- Konten Dinamis Tiap Halaman -->
            <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto">
                @if (session('success'))
                    <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-medium flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800 font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Footer Konsisten -->
            <footer class="border-t border-slate-200 bg-white py-5 px-4 sm:px-8 mt-auto">
                <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-slate-500">
                    <p>© 2026 <strong>EquipLend</strong> — Kelompok 3 Pemrograman Web Lanjut.</p>
                    <p>Program Studi Informatika • FSI UNJANI Cimahi</p>
                </div>
            </footer>
        </div>
    </div>

    <script>
        function showToast(message) {
            const toast = document.getElementById('global-toast');
            const text = document.getElementById('global-toast-text');
            text.textContent = message;
            toast.classList.remove('translate-y-24', 'opacity-0');
            setTimeout(() => {
                toast.classList.add('translate-y-24', 'opacity-0');
            }, 2600);
        }
    </script>
    @stack('scripts')
</body>
</html>