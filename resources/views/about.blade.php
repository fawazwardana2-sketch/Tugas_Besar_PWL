@extends(auth()->check() && auth()->user()->isAdmin() ? 'layouts.app' : 'layouts.guest')

@section('title', 'About Us')
@section('page-title', 'About Us')
@section('page-subtitle', 'Tim pengembang Kelompok 3 & dokumentasi REST API EquipLend')

@section('content')
    <div class="{{ auth()->check() && auth()->user()->isAdmin() ? 'space-y-8' : 'mx-auto max-w-7xl space-y-10 px-4 py-10 sm:px-6 lg:px-8' }}">
        <!-- Hero Overview -->
        <section class="rounded-2xl border border-zinc-200 bg-white p-7 sm:p-10">
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-zinc-200 bg-zinc-50 px-3 py-1 text-xs font-medium text-zinc-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-zinc-900"></span>
                    Tugas Besar Pemrograman Web Lanjut &bull; UNJANI 2026
                </span>

                <h1 class="mt-4 text-3xl font-bold tracking-tight text-zinc-900 sm:text-4xl">
                    Tentang EquipLend &amp; Tim Pengembang
                </h1>

                <p class="mt-3 text-sm leading-relaxed text-zinc-600 sm:text-base">
                    <strong class="text-zinc-900">EquipLend</strong> (<em>Equipment &amp; Goods Lending Management System</em>) adalah aplikasi peminjaman barang dan peralatan berbasis web yang dirancang oleh <strong class="text-zinc-900">Kelompok 3</strong> Program Studi Informatika, Fakultas Sains dan Informatika, Universitas Jenderal Achmad Yani Cimahi.
                </p>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-4 border-t border-zinc-100 pt-7 md:grid-cols-3">
                <div class="rounded-xl border border-zinc-200 bg-zinc-50/60 p-5">
                    <h3 class="text-sm font-semibold text-zinc-900">Laravel REST API &amp; Sanctum</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-zinc-500">Arsitektur backend terstruktur dengan autentikasi berbasis Bearer Token yang aman.</p>
                </div>
                <div class="rounded-xl border border-zinc-200 bg-zinc-50/60 p-5">
                    <h3 class="text-sm font-semibold text-zinc-900">Sirkulasi Stok Real-Time</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-zinc-500">Pemantauan stok fotografi, alat kantor, dan buku beserta status tenggat (overdue).</p>
                </div>
                <div class="rounded-xl border border-zinc-200 bg-zinc-50/60 p-5">
                    <h3 class="text-sm font-semibold text-zinc-900">Multi-Role Access</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-zinc-500">Pemisahan hak akses jelas antara Administrator (pengelola aset) dan Peminjam.</p>
                </div>
            </div>
        </section>

        <!-- Tim Pengembang -->
        <section>
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold tracking-tight text-zinc-900">Struktur Tim Pengembang</h2>
                    <p class="mt-1 text-sm text-zinc-500">Pembagian peran dalam pengembangan EquipLend.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" onclick="filterTeam('all', this)" class="filter-btn rounded-full bg-zinc-900 px-4 py-1.5 text-xs font-medium text-white transition">
                        Semua (4)
                    </button>
                    <button type="button" onclick="filterTeam('backend', this)" class="filter-btn rounded-full border border-zinc-200 bg-white px-4 py-1.5 text-xs font-medium text-zinc-700 transition hover:border-zinc-400">
                        Backend &amp; DB
                    </button>
                    <button type="button" onclick="filterTeam('frontend', this)" class="filter-btn rounded-full border border-zinc-200 bg-white px-4 py-1.5 text-xs font-medium text-zinc-700 transition hover:border-zinc-400">
                        Frontend &amp; UI/UX
                    </button>
                </div>
            </div>

            @php
                $members = [
                    ['initials' => 'MFRW', 'name' => 'Mochamad Fawaz Rizqi Wardana', 'role' => 'Ketua & Backend Dev', 'desc' => 'REST API Laravel & Autentikasi Sanctum', 'cat' => 'backend'],
                    ['initials' => 'ASL', 'name' => 'Anisa Syawal Lina', 'role' => 'Database Specialist', 'desc' => 'Perancangan ERD & Skema Database', 'cat' => 'backend'],
                    ['initials' => 'GCM', 'name' => 'Giya Cania Manggara', 'role' => 'Frontend Developer', 'desc' => 'Antarmuka Web & Slicing UI', 'cat' => 'frontend'],
                    ['initials' => 'MHF', 'name' => 'Muhammad Hafiz Firasyan', 'role' => 'UI/UX & QA Testing', 'desc' => 'Desain Antarmuka & Pengujian CRUD', 'cat' => 'frontend'],
                ];
            @endphp

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                @foreach ($members as $m)
                    <div data-category="{{ $m['cat'] }}" class="team-card rounded-2xl border border-zinc-200 bg-white p-6 transition hover:border-zinc-300 hover:shadow-sm">
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-zinc-900 text-xs font-bold text-white">
                                {{ $m['initials'] }}
                            </div>
                            <div class="min-w-0">
                                <h3 class="truncate text-base font-semibold text-zinc-900">{{ $m['name'] }}</h3>
                                <p class="mt-0.5 text-xs text-zinc-500">{{ $m['desc'] }}</p>
                            </div>
                        </div>
                        <div class="mt-4 border-t border-zinc-100 pt-3.5">
                            <span class="rounded-full border border-zinc-200 bg-zinc-50 px-3 py-0.5 text-xs font-medium text-zinc-800">{{ $m['role'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Daftar Endpoint REST API -->
        <section class="rounded-2xl border border-zinc-200 bg-white shadow-sm">
            <div class="border-b border-zinc-200 px-6 py-5">
                <h2 class="text-base font-semibold text-zinc-900">Daftar Endpoint REST API Laravel</h2>
                <p class="mt-0.5 text-xs text-zinc-500">Format pertukaran data JSON dengan autentikasi Laravel Sanctum Bearer Token</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-100 text-left text-sm">
                    <thead class="bg-zinc-50 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                        <tr>
                            <th class="px-6 py-3">Method</th>
                            <th class="px-6 py-3">Endpoint Path</th>
                            <th class="px-6 py-3">Fungsi / Deskripsi Fitur</th>
                            <th class="px-6 py-3">Autentikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @php
                            $endpoints = [
                                ['method' => 'POST', 'dot' => 'bg-emerald-500', 'path' => '/api/v1/register', 'desc' => 'Registrasi akun peminjam baru', 'auth' => 'Public'],
                                ['method' => 'POST', 'dot' => 'bg-emerald-500', 'path' => '/api/v1/login', 'desc' => 'Verifikasi login & penerbitan Bearer Token Sanctum', 'auth' => 'Public'],
                                ['method' => 'POST', 'dot' => 'bg-emerald-500', 'path' => '/api/v1/logout', 'desc' => 'Mencabut access token aktif', 'auth' => 'Bearer Token'],
                                ['method' => 'GET', 'dot' => 'bg-zinc-900', 'path' => '/api/v1/user', 'desc' => 'Mengambil data profil pengguna yang sedang login', 'auth' => 'Bearer Token'],
                                ['method' => 'PUT', 'dot' => 'bg-amber-500', 'path' => '/api/v1/user/profile', 'desc' => 'Memperbarui profil & password pengguna', 'auth' => 'Bearer Token'],
                                ['method' => 'GET', 'dot' => 'bg-zinc-900', 'path' => '/api/v1/items', 'desc' => 'Menampilkan daftar katalog barang & stok', 'auth' => 'Bearer Token'],
                                ['method' => 'POST', 'dot' => 'bg-emerald-500', 'path' => '/api/v1/items', 'desc' => 'Menambahkan inventaris barang baru', 'auth' => 'Bearer Token (Admin)'],
                                ['method' => 'PUT', 'dot' => 'bg-amber-500', 'path' => '/api/v1/items/{item}', 'desc' => 'Memperbarui data inventaris barang', 'auth' => 'Bearer Token (Admin)'],
                                ['method' => 'DELETE', 'dot' => 'bg-rose-500', 'path' => '/api/v1/items/{item}', 'desc' => 'Menghapus barang dari katalog', 'auth' => 'Bearer Token (Admin)'],
                                ['method' => 'GET', 'dot' => 'bg-zinc-900', 'path' => '/api/v1/borrowings', 'desc' => 'Menampilkan daftar transaksi peminjaman', 'auth' => 'Bearer Token'],
                                ['method' => 'POST', 'dot' => 'bg-emerald-500', 'path' => '/api/v1/borrowings', 'desc' => 'Membuat pengajuan peminjaman baru', 'auth' => 'Bearer Token'],
                                ['method' => 'PUT/PATCH', 'dot' => 'bg-amber-500', 'path' => '/api/v1/borrowings/{peminjaman}/status', 'desc' => 'Memperbarui status transaksi peminjaman', 'auth' => 'Bearer Token (Admin)'],
                                ['method' => 'DELETE', 'dot' => 'bg-rose-500', 'path' => '/api/v1/borrowings/{peminjaman}', 'desc' => 'Membatalkan pengajuan pending milik sendiri atau oleh admin', 'auth' => 'Bearer Token'],
                            ];
                        @endphp
                        @foreach ($endpoints as $ep)
                            <tr class="hover:bg-zinc-50/70">
                                <td class="whitespace-nowrap px-6 py-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200 bg-zinc-50 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-zinc-800">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $ep['dot'] }}"></span>
                                        {{ $ep['method'] }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-3 font-mono text-xs font-medium text-zinc-900">{{ $ep['path'] }}</td>
                                <td class="px-6 py-3 text-xs text-zinc-600">{{ $ep['desc'] }}</td>
                                <td class="whitespace-nowrap px-6 py-3 text-xs text-zinc-500">{{ $ep['auth'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Tech Stack Dark Banner -->
        <section class="flex flex-col items-start justify-between gap-5 rounded-2xl bg-zinc-900 p-6 text-white sm:p-8 md:flex-row md:items-center">
            <div>
                <span class="font-mono text-xs text-zinc-400">TECH STACK</span>
                <h3 class="mt-1 text-lg font-bold tracking-tight">Arsitektur &amp; Teknologi</h3>
                <p class="mt-1 text-sm text-zinc-400">Dibangun sebagai Tugas Besar Pemrograman Web Lanjut UNJANI.</p>
            </div>
            <div class="flex flex-wrap gap-2 font-mono text-xs">
                <span class="rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-1.5 text-zinc-200">Laravel {{ app()->version() }}</span>
                <span class="rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-1.5 text-zinc-200">Tailwind CSS</span>
                <span class="rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-1.5 text-zinc-200">Sanctum Auth</span>
                <span class="rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-1.5 text-zinc-200">REST API</span>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    function filterTeam(category, btn) {
        document.querySelectorAll('.filter-btn').forEach(b => {
            b.className = 'filter-btn rounded-full border border-zinc-200 bg-white px-4 py-1.5 text-xs font-medium text-zinc-700 transition hover:border-zinc-400';
        });
        btn.className = 'filter-btn rounded-full bg-zinc-900 px-4 py-1.5 text-xs font-medium text-white transition';

        document.querySelectorAll('.team-card').forEach(card => {
            card.style.display = (category === 'all' || card.dataset.category === category) ? 'block' : 'none';
        });
    }
</script>
@endpush
