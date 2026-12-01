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

                <a href="/dashboard"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is('dashboard') ? 'bg-blue-50 text-blue-600 border border-blue-100 shadow-xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Dashboard
                </a>

                <a href="/about"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is('about') ? 'bg-blue-50 text-blue-600 border border-blue-100 shadow-xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    About Us
                </a>

                <div class="pt-4">
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Autentikasi</p>
                    <a href="/login"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:bg-rose-50 hover:text-rose-600 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Halaman Login
                    </a>
                </div>
            </nav>

            <!-- Active User Card di Bawah Sidebar -->
            <div class="p-4 border-t border-slate-100">
                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div class="w-9 h-9 rounded-lg bg-indigo-600 text-white font-bold text-xs flex items-center justify-center shrink-0">
                        GCM
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-slate-900 truncate">Giya Cania Manggara</p>
                        <p class="text-[11px] text-slate-500 truncate">Admin • 2550081114</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Area Konten Kanan -->
        <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
            <!-- Glassmorphism Top Navbar -->
            <header class="sticky top-0 z-20 h-16 backdrop-blur-md bg-white/80 border-b border-slate-200/80 px-4 sm:px-8 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <!-- Menu Mobile Sederhana -->
                    <div class="flex lg:hidden items-center gap-2">
                        <a href="/dashboard" class="text-xs font-semibold px-2.5 py-1.5 rounded-lg {{ request()->is('dashboard') ? 'bg-blue-50 text-blue-600' : 'text-slate-600' }}">Dashboard</a>
                        <a href="/about" class="text-xs font-semibold px-2.5 py-1.5 rounded-lg {{ request()->is('about') ? 'bg-blue-50 text-blue-600' : 'text-slate-600' }}">About Us</a>
                    </div>
                    <span class="hidden lg:inline-block text-sm font-medium text-slate-500">
                        @yield('breadcrumb', 'Sistem Peminjaman Barang & Peralatan')
                    </span>
                </div>

                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 text-xs font-mono text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-full">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Laravel 13 Ready
                    </span>
                </div>
            </header>

            <!-- Konten Dinamis Tiap Halaman -->
            <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto">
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