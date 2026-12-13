@extends('layouts.app')

@section('title', 'Profil Akun - EquipLend')
@section('header', 'Profil & Pengaturan Akun')

@section('content')
@php
    $user = auth()->user();
    $isAdmin = strtolower($user->role ?? 'peminjam') === 'admin';
    $hasUsername = \Illuminate\Support\Facades\Schema::hasColumn('users', 'username');
@endphp

<div class="max-w-4xl space-y-6">
    <!-- Kartu Ringkasan Identitas Akun -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-slate-900 text-white font-bold text-xl flex items-center justify-center uppercase shrink-0">
                {{ substr($user->name ?? 'U', 0, 1) }}
            </div>
            <div>
                <div class="flex items-center gap-2.5">
                    <h1 class="text-lg font-bold text-slate-900">{{ $user->name }}</h1>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $isAdmin ? 'bg-amber-100 text-amber-800' : 'bg-indigo-50 text-indigo-700' }}">
                        {{ $isAdmin ? 'Administrator' : 'Peminjam' }}
                    </span>
                </div>
                <p class="text-sm text-slate-500 mt-0.5">{{ $user->email }}</p>
                <p class="text-xs text-slate-400 mt-1">
                    Terdaftar sejak {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Form Pembaruan Profil & Kata Sandi -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="text-base font-bold text-slate-900">Perbarui Informasi Akun</h2>
        <p class="text-xs text-slate-500 mt-1 mb-6">
            Ubah data profil Anda di bawah ini. Kosongkan kolom kata sandi jika tidak ingin menggantinya.
        </p>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">
                </div>

                @if ($hasUsername)
                    <div>
                        <label for="username" class="block text-xs font-semibold text-slate-700 mb-1.5">Username</label>
                        <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" required
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">
                    </div>
                @endif
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">
            </div>

            <div class="pt-3 border-t border-slate-100">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Ubah Kata Sandi (Opsional)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                        <input type="password" id="password" name="password" placeholder="Minimal 6 karakter"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi baru"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">
                    </div>
                </div>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit"
                        class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection