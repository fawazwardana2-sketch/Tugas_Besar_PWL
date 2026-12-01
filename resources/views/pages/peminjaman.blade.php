@extends('layouts.app')

@section('title', 'About Us')

@section('content')
<div class="space-y-6 max-w-5xl">
    <!-- Header -->
    <div class="border-b border-slate-200 pb-5">
        <h1 class="text-2xl font-bold text-slate-900">About Us</h1>
    </div>

    <!-- Kotak Deskripsi Tim Kelompok 3 (Sesuai Wireframe Gambar 5) -->
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-base font-bold text-slate-900">About Us - Tim Kelompok 3</h2>
        <p class="text-sm text-slate-600 leading-relaxed mt-2">
            <strong>EquipLend (Equipment &amp; Goods Lending Management System)</strong> dikembangkan oleh Kelompok 3
            Program Studi Informatika, Fakultas Sains dan Informatika, Universitas Jenderal Achmad Yani (Tahun 2026)
            untuk memenuhi Tugas Besar Pemrograman Web Lanjut. Aplikasi ini dibangun menggunakan arsitektur modern
            Laravel, PostgreSQL, dan Tailwind CSS guna merapikan pencatatan katalog inventaris serta mempercepat proses
            verifikasi peminjaman dan pengembalian peralatan.
        </p>
    </div>

    <!-- Grid 2x2 Kartu Profil Anggota (Sesuai Wireframe Gambar 5) -->
    @php
        $members = [
            [
                'name' => 'Muhammad Hafiz Firasyan',
                'nim' => '2550081097',
                'role' => 'Frontend Developer',
                'desc' => 'Bertanggung jawab merancang dan mengimplementasikan antarmuka pengguna responsif serta integrasi data tampilan.',
                'initials' => 'HF'
            ],
            [
                'name' => 'Mochamad Fawaz Rizqi Wardana',
                'nim' => '2550081108',
                'role' => 'Backend Developer',
                'desc' => 'Bertanggung jawab membangun arsitektur server Laravel, autentikasi, serta logika transaksi peminjaman.',
                'initials' => 'FW'
            ],
            [
                'name' => 'Giya Cania Manggara',
                'nim' => '2550081114',
                'role' => 'UI/UX & System Analyst',
                'desc' => 'Bertanggung jawab menyusun alur sistem, wireframe antarmuka, dan dokumentasi kebutuhan aplikasi.',
                'initials' => 'GC'
            ],
            [
                'name' => 'Anisa Syawal Lina',
                'nim' => '2550081072',
                'role' => 'Database & Quality Assurance',
                'desc' => 'Bertanggung jawab merancang skema basis data PostgreSQL serta pengujian fungsionalitas sistem.',
                'initials' => 'AS'
            ],
        ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach ($members as $member)
            <div class="bg-white rounded-xl border border-slate-200 p-6 flex flex-col items-center text-center">
                <!-- Lingkaran Foto / Inisial -->
                <div class="w-16 h-16 rounded-full bg-slate-200 text-slate-700 font-bold text-lg flex items-center justify-center mb-3">
                    {{ $member['initials'] }}
                </div>

                <h3 class="font-bold text-slate-900 text-base">{{ $member['name'] }}</h3>
                <p class="text-xs text-slate-500 mt-1">NIM: {{ $member['nim'] }}</p>

                <span class="mt-3 px-4 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-medium">
                    {{ $member['role'] }}
                </span>

                <p class="text-xs text-slate-500 leading-relaxed mt-3 max-w-sm">
                    {{ $member['desc'] }}
                </p>
            </div>
        @endforeach
    </div>
</div>
@endsection