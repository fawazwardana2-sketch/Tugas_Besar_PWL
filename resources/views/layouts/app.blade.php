<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EquipLend') - Sistem Peminjaman Barang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <div class="min-h-screen flex">
        <!-- Sidebar Kiri -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-slate-200 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-200">
            <div>
                <!-- Brand -->
                <div class="h-16 px-6 flex items-center justify-between border-b border-slate-100">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-slate-900 text-white flex items-center justify-center font-bold text-sm">
                            EL
                        </div>
                        <span class="font-bold text-lg text-slate-900 tracking-tight">EquipLend</span>
                    </a>
                    <button onclick="toggleSidebar()" class="lg:hidden text-slate-500 hover:text-slate-800 text-xl">&times;</button>
                </div>

                <!-- Menu Navigasi (Sesuai Wireframe) -->
                <nav class="p-4 space-y-1.5">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('peminjaman') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('peminjaman') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <span>Pengelolaan Peminjaman</span>
                    </a>

                    <a href="{{ route('profile') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('profile') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <span>Profil</span>
                    </a>

                    <a href="{{ route('about') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('about') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <span>About Us</span>
                    </a>
                </nav>
            </div>

            <!-- Bagian Bawah Sidebar: Info User & Logout -->
            <div class="p-4 border-t border-slate-100 space-y-3">
                <div class="px-3 py-2 rounded-lg bg-slate-50 border border-slate-200/70">
                    <p id="sidebarUserName" class="text-xs font-semibold text-slate-800 truncate">Admin Laboran</p>
                    <p id="sidebarUserRole" class="text-[11px] text-slate-500 capitalize">Role: Admin</p>
                </div>

                <button type="button" onclick="handleLogout()"
                        class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 transition">
                    <span>Logout</span>
                </button>
            </div>
        </aside>

        <!-- Area Konten Kanan -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar Mobile -->
            <header class="lg:hidden h-14 bg-white border-b border-slate-200 px-4 flex items-center justify-between">
                <button onclick="toggleSidebar()" class="px-2.5 py-1.5 rounded-md border border-slate-300 text-sm font-medium text-slate-700">
                    Menu
                </button>
                <span class="font-bold text-slate-900">EquipLend</span>
                <div class="w-12"></div>
            </header>

            <main class="flex-1 p-5 lg:p-8 max-w-7xl w-full mx-auto">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
        }

        // Sinkronisasi nama/role dari localStorage (hasil login)
        document.addEventListener('DOMContentLoaded', () => {
            const savedUser = JSON.parse(localStorage.getItem('equiplend_user') || 'null');
            if (savedUser) {
                document.getElementById('sidebarUserName').textContent = savedUser.name || savedUser.email;
                document.getElementById('sidebarUserRole').textContent = 'Role: ' + (savedUser.role || 'Peminjam');
            }
        });

        async function handleLogout() {
            const token = localStorage.getItem('equiplend_token');
            if (token) {
                try {
                    await fetch('/api/v1/logout', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': 'Bearer ' + token
                        }
                    });
                } catch (e) {}
            }
            localStorage.removeItem('equiplend_token');
            localStorage.removeItem('equiplend_user');
            window.location.href = "{{ route('login') }}";
        }
    </script>
    @stack('scripts')
</body>
</html>