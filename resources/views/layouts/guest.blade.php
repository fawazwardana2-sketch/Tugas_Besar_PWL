<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Peminjaman Peralatan') — EquipLend</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <script>try { document.documentElement.classList.toggle('night',localStorage.theme==='night') } catch {}</script>
    <style>
        body { font-family: 'Inter Variable', ui-sans-serif, system-ui, -apple-system, sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
    @stack('styles')
</head>
<body class="flex min-h-full flex-col bg-white text-zinc-900 antialiased">
    <!-- Top Navbar -->
    <header class="no-print sticky top-0 z-30 border-b border-zinc-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-8">
                <a href="{{ route('katalog') }}" class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-zinc-900 text-white">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </span>
                    <span class="text-base font-bold tracking-tight text-zinc-900">EquipLend</span>
                </a>

                <nav class="hidden items-center gap-5 xl:flex">
                    <a href="{{ route('katalog') }}"
                       class="text-sm transition {{ request()->routeIs('katalog') ? 'font-semibold text-zinc-900' : 'font-medium text-zinc-500 hover:text-zinc-900' }}">
                        Katalog
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="text-sm transition {{ request()->routeIs('dashboard') ? 'font-semibold text-zinc-900' : 'font-medium text-zinc-500 hover:text-zinc-900' }}">
                            Dashboard
                        </a>
                        @if (!auth()->user()->isAdmin())
                            <a href="{{ route('peminjaman.index') }}"
                               class="text-sm transition {{ request()->routeIs('peminjaman.*') ? 'font-semibold text-zinc-900' : 'font-medium text-zinc-500 hover:text-zinc-900' }}">
                                Peminjaman Saya
                            </a>
                            <a href="{{ route('profile.edit') }}"
                               class="text-sm transition {{ request()->routeIs('profile.*') ? 'font-semibold text-zinc-900' : 'font-medium text-zinc-500 hover:text-zinc-900' }}">
                                Profil
                            </a>
                        @endif
                    @endauth
                    <a href="{{ route('about') }}"
                       class="text-sm transition {{ request()->routeIs('about') ? 'font-semibold text-zinc-900' : 'font-medium text-zinc-500 hover:text-zinc-900' }}">
                        About Us
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                    <button type="button" class="theme-toggle" aria-label="Ganti tema" title="Ganti tema">◐</button>
                @auth
                    <span class="hidden max-w-[160px] truncate text-sm font-medium text-zinc-700 sm:inline">
                        {{ auth()->user()->name }}
                    </span>
                    <span class="hidden rounded-md border border-zinc-200 px-2 py-0.5 text-[11px] font-medium text-zinc-600 sm:inline">
                        {{ auth()->user()->isAdmin() ? 'Admin' : 'Peminjam' }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-lg border border-zinc-200 bg-white px-3.5 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-50 hover:text-zinc-900">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-3.5 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-100 hover:text-zinc-900">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-zinc-800">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>

        <!-- Mobile Quick Navigation -->
        <div class="flex items-center gap-1.5 overflow-x-auto border-t border-zinc-100 px-4 py-2 xl:hidden">
            <a href="{{ route('katalog') }}" class="whitespace-nowrap rounded-lg px-2.5 py-1 text-xs font-medium {{ request()->routeIs('katalog') ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:bg-zinc-100' }}">Katalog</a>
            @auth
                <a href="{{ route('dashboard') }}" class="whitespace-nowrap rounded-lg px-2.5 py-1 text-xs font-medium {{ request()->routeIs('dashboard') ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:bg-zinc-100' }}">Dashboard</a>
                @if (!auth()->user()->isAdmin())
                    <a href="{{ route('peminjaman.index') }}" class="whitespace-nowrap rounded-lg px-2.5 py-1 text-xs font-medium {{ request()->routeIs('peminjaman.*') ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:bg-zinc-100' }}">Peminjaman</a>
                    <a href="{{ route('profile.edit') }}" class="whitespace-nowrap rounded-lg px-2.5 py-1 text-xs font-medium {{ request()->routeIs('profile.*') ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:bg-zinc-100' }}">Profil</a>
                @endif
            @endauth
            <a href="{{ route('about') }}" class="whitespace-nowrap rounded-lg px-2.5 py-1 text-xs font-medium {{ request()->routeIs('about') ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:bg-zinc-100' }}">About Us</a>
        </div>
    </header>

    <!-- Main -->
    <main class="flex-1">
        @if (session('success') || session('error') || session('info') || $errors->any())
            <div class="no-print mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div class="mb-4 flex items-center gap-3 rounded-xl border border-zinc-200 bg-white px-4 py-3 text-sm text-zinc-800 shadow-xs" role="alert">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-zinc-900 text-white">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                        </span>
                        <div class="flex-1 font-medium">{{ session('success') }}</div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-zinc-400 hover:text-zinc-900" aria-label="Tutup">&times;</button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 flex items-center gap-3 rounded-xl border border-zinc-200 border-l-4 border-l-rose-500 bg-white px-4 py-3 text-sm text-zinc-800 shadow-xs" role="alert">
                        <div class="flex-1 font-medium">{{ session('error') }}</div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-zinc-400 hover:text-zinc-900" aria-label="Tutup">&times;</button>
                    </div>
                @endif

                @if (session('info'))
                    <div class="mb-4 flex items-center gap-3 rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm text-zinc-800" role="alert">
                        <div class="flex-1 font-medium">{{ session('info') }}</div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-zinc-400 hover:text-zinc-900" aria-label="Tutup">&times;</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-xl border border-zinc-200 border-l-4 border-l-amber-500 bg-white px-4 py-3 text-sm text-zinc-800 shadow-xs" role="alert">
                        <p class="font-semibold text-zinc-900">Periksa kembali data yang dimasukkan:</p>
                        <ul class="mt-1 list-inside list-disc space-y-0.5 text-xs text-zinc-600 sm:text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        @auth
            @if(!auth()->user()->isAdmin())
                <div class="no-print mx-auto flex max-w-7xl justify-end gap-4 px-5 pt-3 text-xs font-semibold text-blue-700">

                    <a href="{{ route('calendar') }}">Kalender</a>
                    <a href="{{ route('notifications') }}">Notifikasi</a>
                </div>
            @endif
        @endauth
        @yield('content')
    </main>

    <!-- Quiet Light Footer -->
    <footer class="no-print mt-16 border-t border-zinc-200 bg-zinc-50">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-8 text-sm text-zinc-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="font-semibold text-zinc-900">EquipLend</span>
                <span>&bull;</span>
                <span>Sistem pencatatan inventaris dan peminjaman peralatan.</span>
            </div>
            <p class="text-xs text-zinc-400">&copy; {{ date('Y') }} EquipLend</p>
        </div>
    </footer>

    @stack('scripts')

</body>
</html>
