<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — EquipLend</title>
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
<body class="h-full bg-zinc-50 text-zinc-900 antialiased">
    @php
        $navItems = [
            [
                'label' => 'Dashboard',
                'route' => 'dashboard',
                'active' => request()->routeIs('dashboard'),
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />',
            ],
            [
                'label' => 'Data Barang',
                'route' => 'items.index',
                'active' => request()->routeIs('items.*'),
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />',
            ],
            [
                'label' => 'Peminjaman',
                'route' => 'peminjaman.index',
                'active' => request()->routeIs('peminjaman.*'),
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />',
            ],
            [
                'label' => 'Pengguna',
                'route' => 'users.index',
                'active' => request()->routeIs('users.*'),
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />',
            ],
            [
                'label' => 'Profil Saya',
                'route' => 'profile.edit',
                'active' => request()->routeIs('profile.*'),
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />',
            ],
            [
                'label' => 'About Us',
                'route' => 'about',
                'active' => request()->routeIs('about'),
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />',
            ],
        ];
        $extra=[
            'calendar'=>['Kalender','M3 5h18v16H3z M7 3v4m10-4v4M3 10h18'],
            'notifications'=>['Notifikasi','M5 10a7 7 0 0114 0v5l2 3H3l2-3z M10 21h4'],
            'categories'=>['Kategori & kondisi','M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z'],
            'report'=>['Laporan','M4 3v18h17M9 17V9m5 8V4m5 13v-6']
        ];
        foreach($extra as $route=>[$label,$path]){
            if(!auth()->user()->isAdmin() && in_array($route,['categories','report'])) continue;
            array_splice($navItems,3,0,[['route'=>$route,'label'=>$label,'active'=>request()->routeIs($route),'icon'=>'<path stroke-width="1.7" stroke-linejoin="round" d="'.$path.'"/>']]);
        }
    @endphp

    <div class="flex min-h-full">
        <!-- Mobile Sidebar Backdrop -->
        <div id="sidebarBackdrop" class="no-print fixed inset-0 z-30 hidden bg-black/40 backdrop-blur-sm lg:hidden" onclick="toggleSidebar(false)"></div>

        <!-- Clean White Sidebar -->
        <aside id="sidebar" class="no-print fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-zinc-200 bg-white transition-transform duration-200 ease-out lg:static lg:translate-x-0">
            <!-- Brand -->
            <div class="flex h-16 items-center gap-2.5 border-b border-zinc-200 px-5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-zinc-900 text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </span>
                <div class="leading-tight">
                    <p class="text-base font-bold tracking-tight text-zinc-900">EquipLend</p>
                    <p class="text-[11px] text-zinc-500">Admin</p>
                </div>
                <button type="button" class="ml-auto rounded-lg p-1.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-900 lg:hidden" onclick="toggleSidebar(false)" aria-label="Tutup menu">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto space-y-1 px-3 py-5">
                @foreach ($navItems as $item)
                    @continue(!auth()->user()->isAdmin() && in_array($item['route'],['users.index','items.index']))
                    <a href="{{ route($item['route']) }}"
                       class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ $item['active'] ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900' }}">
                        <svg class="h-5 w-5 shrink-0 {{ $item['active'] ? 'text-white' : 'text-zinc-400 group-hover:text-zinc-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            {!! $item['icon'] !!}
                        </svg>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach

                <div class="mt-5 border-t border-zinc-200 pt-4">
                    <a href="{{ route('katalog') }}"
                       class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900">
                        <svg class="h-5 w-5 shrink-0 text-zinc-400 group-hover:text-zinc-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                        <span>Lihat Katalog</span>
                    </a>
                </div>
            </nav>

        </aside>

        <!-- Main Content Area -->
        <div class="flex min-w-0 flex-1 flex-col">
            <!-- Topbar -->
            <header class="no-print sticky top-0 z-20 flex h-16 items-center justify-between border-b border-zinc-200 bg-white px-4 sm:px-6 lg:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" class="rounded-lg border border-zinc-200 p-2 text-zinc-600 hover:bg-zinc-50 lg:hidden" onclick="toggleSidebar(true)" aria-label="Buka menu">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div class="min-w-0">
                        <h1 class="truncate text-lg font-bold tracking-tight text-zinc-900">@yield('page-title', 'Dashboard')</h1>
                        @hasSection('page-subtitle')
                            <p class="truncate text-xs text-zinc-500">@yield('page-subtitle')</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    <button type="button" class="theme-toggle" aria-label="Ganti tema" title="Ganti tema">◐</button>
                    @auth
                        <span class="hidden max-w-[160px] truncate text-sm font-medium text-zinc-600 md:inline">
                            {{ auth()->user()->name }}
                        </span>
                    @endauth
                    <a href="{{ route('peminjaman.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-zinc-900 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-zinc-800 sm:text-sm">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span class="hidden sm:inline">Pinjam Baru</span>
                    </a>
                    @auth
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="rounded-lg border border-zinc-200 bg-white px-3.5 py-2 text-xs font-medium text-zinc-700 transition hover:bg-zinc-50 hover:text-zinc-900 sm:text-sm">
                                Keluar
                            </button>
                        </form>
                    @endauth
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <!-- Flash Messages -->
                @if (session('success'))
                    <div class="no-print mb-5 flex items-center gap-3 rounded-xl border border-zinc-200 bg-white px-4 py-3 text-sm text-zinc-800 shadow-xs" role="alert">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-zinc-900 text-white">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                        </span>
                        <div class="flex-1 font-medium">{{ session('success') }}</div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-zinc-400 hover:text-zinc-900" aria-label="Tutup">&times;</button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="no-print mb-5 flex items-center gap-3 rounded-xl border border-zinc-200 border-l-4 border-l-rose-500 bg-white px-4 py-3 text-sm text-zinc-800 shadow-xs" role="alert">
                        <div class="flex-1 font-medium">{{ session('error') }}</div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-zinc-400 hover:text-zinc-900" aria-label="Tutup">&times;</button>
                    </div>
                @endif

                @if (session('info'))
                    <div class="no-print mb-5 flex items-center gap-3 rounded-xl border border-zinc-200 bg-white px-4 py-3 text-sm text-zinc-800" role="alert">
                        <div class="flex-1 font-medium">{{ session('info') }}</div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-zinc-400 hover:text-zinc-900" aria-label="Tutup">&times;</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="no-print mb-5 rounded-xl border border-zinc-200 border-l-4 border-l-amber-500 bg-white px-4 py-3 text-sm text-zinc-800 shadow-xs" role="alert">
                        <p class="font-semibold text-zinc-900">Mohon periksa kembali input Anda:</p>
                        <ul class="mt-1 list-inside list-disc space-y-0.5 text-xs text-zinc-600 sm:text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="no-print border-t border-zinc-200 bg-white px-6 py-3.5 text-center text-xs text-zinc-500 sm:flex sm:items-center sm:justify-between sm:text-left">
                <span>&copy; {{ date('Y') }} EquipLend</span>
            </footer>
        </div>
    </div>

    <script>
        function toggleSidebar(show) {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (show) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }
    </script>
    @stack('scripts')

</body>
</html>
