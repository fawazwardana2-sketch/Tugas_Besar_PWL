@extends('layouts.app')

@section('title', 'About Us - EquipLend')
@section('header', 'About Us & Profil Tim Pengembang')

@section('content')
@php
    // Silakan sesuaikan data daftar anggota & profil masing-masing kelompok Anda di bawah ini
    $anggota = [
        [
            'nama' => 'Hafiz (Anggota 1)',
            'nim' => '1202230001',
            'kelas' => 'SI-47-01',
            'peran' => 'Project Manager & Fullstack Developer',
            'deskripsi' => 'Bertanggung jawab atas perancangan arsitektur sistem, autentikasi berbasis role, serta integrasi dashboard.',
        ],
        [
            'nama' => 'Anggota Kelompok 2',
            'nim' => '1202230002',
            'kelas' => 'SI-47-01',
            'peran' => 'Backend & REST API Developer',
            'deskripsi' => 'Mengembangkan struktur database relasional, validasi transaksi peminjaman, dan endpoint REST API.',
        ],
        [
            'nama' => 'Anggota Kelompok 3',
            'nim' => '1202230003',
            'kelas' => 'SI-47-01',
            'peran' => 'Frontend & UI/UX Designer',
            'deskripsi' => 'Merancang antarmuka pengguna responsif menggunakan Blade dan Tailwind CSS untuk portal Peminjam dan Admin.',
        ],
        [
            'nama' => 'Anggota Kelompok 4',
            'nim' => '1202230004',
            'kelas' => 'SI-47-01',
            'peran' => 'Database & Quality Assurance',
            'deskripsi' => 'Menyusun skema migrasi data inventaris, pengujian alur CRUD, serta dokumentasi sistem.',
        ],
    ];
@endphp

<div class="max-w-6xl space-y-6">
    <!-- Tentag Aplikasi -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-11 h-11 rounded-2xl bg-slate-900 text-white flex items-center justify-center font-bold text-base">
                EL
            </div>
            <div>
                <h1 class="text-xl font-bold text-slate-900">EquipLend</h1>
                <p class="text-xs text-slate-500">Sistem Manajemen Peminjaman &amp; Inventaris Barang Berbasis Web</p>
            </div>
        </div>

        <p class="text-sm text-slate-600 leading-relaxed">
            <strong>EquipLend</strong> dikembangkan untuk mempermudah pengelolaan inventaris serta transaksi peminjaman barang pada kategori <strong>Buku</strong>, <strong>Alat Kantor</strong>, dan <strong>Fotografi</strong>. Sistem memisahkan hak akses antara <strong>Peminjam</strong> dan <strong>Administrator</strong> serta menyediakan layanan <strong>REST API</strong> untuk pertukaran data inventaris.
        </p>
    </div>

    <!-- Daftar Anggota & Profil Masing-Masing (Sesuai Poin vi Persyaratan) -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
        <div class="mb-6">
            <h2 class="text-lg font-bold text-slate-900">Daftar Anggota &amp; Profil Pengembang</h2>
            <p class="text-xs text-slate-500 mt-1">Tim pengembang aplikasi EquipLend — Tugas Besar Pemrograman Web Lanjut</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach ($anggota as $person)
                <div class="rounded-2xl border border-slate-200 p-5 flex items-start gap-4 hover:border-slate-300 transition">
                    <div class="w-12 h-12 rounded-2xl bg-slate-900 text-white font-bold text-base flex items-center justify-center uppercase shrink-0">
                        {{ substr($person['nama'], 0, 1) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h3 class="text-base font-bold text-slate-900">{{ $person['nama'] }}</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-mono font-semibold bg-slate-100 text-slate-700">
                                {{ $person['nim'] }}
                            </span>
                        </div>
                        <p class="text-xs font-semibold text-indigo-600 mt-1">
                            {{ $person['peran'] }} &bull; {{ $person['kelas'] }}
                        </p>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                            {{ $person['deskripsi'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Dokumentasi Singkat Endpoint REST API (Poin v) -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="text-base font-bold text-slate-900 mb-1">Endpoint REST API Inventaris (Poin v)</h2>
        <p class="text-xs text-slate-500 mb-4">Dapat diuji langsung melalui Postman, Insomnia, maupun browser untuk method GET.</p>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-2.5">Method</th>
                        <th class="px-4 py-2.5">Endpoint</th>
                        <th class="px-4 py-2.5">Fungsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 font-mono">
                    <tr>
                        <td class="px-4 py-2.5 text-emerald-700 font-bold">GET</td>
                        <td class="px-4 py-2.5">/api/barang</td>
                        <td class="px-4 py-2.5 font-sans text-slate-600">Menampilkan seluruh data barang (JSON)</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2.5 text-blue-700 font-bold">POST</td>
                        <td class="px-4 py-2.5">/api/barang</td>
                        <td class="px-4 py-2.5 font-sans text-slate-600">Menambahkan data barang baru</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2.5 text-amber-700 font-bold">PUT</td>
                        <td class="px-4 py-2.5">/api/barang/{id}</td>
                        <td class="px-4 py-2.5 font-sans text-slate-600">Memperbarui data barang berdasarkan ID</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2.5 text-red-700 font-bold">DELETE</td>
                        <td class="px-4 py-2.5">/api/barang/{id}</td>
                        <td class="px-4 py-2.5 font-sans text-slate-600">Menghapus data barang berdasarkan ID</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection