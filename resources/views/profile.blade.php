@extends(auth()->user()->isAdmin() ? 'layouts.app' : 'layouts.guest')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')
@section('page-subtitle', 'Perbarui informasi identitas akun dan kata sandi Anda')

@section('content')
    @php
        $initials = collect(explode(' ', $user->name))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
        $totalBorrowings = $user->borrowings()->count();
    @endphp

    <div class="{{ auth()->user()->isAdmin() ? 'max-w-4xl' : 'mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8' }}">
        @if (!auth()->user()->isAdmin())
            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Profil Saya</h1>
                <p class="mt-1 text-sm text-zinc-500">Perbarui informasi akun dan kata sandi Anda.</p>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Form Edit Profil -->
            <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm sm:p-8 lg:col-span-2">
                <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-medium text-zinc-700">Nama Lengkap</label>
                        <input type="text" id="name" name="name" required value="{{ old('name', $user->name) }}"
                               class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="username" class="mb-1.5 block text-sm font-medium text-zinc-700">Username</label>
                            <input type="text" id="username" name="username" required value="{{ old('username', $user->username) }}"
                                   class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                        </div>
                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-medium text-zinc-700">Email</label>
                            <input type="email" id="email" name="email" required value="{{ old('email', $user->email) }}"
                                   class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                        </div>
                    </div>

                    <div class="border-t border-zinc-100 pt-4">
                        <p class="mb-3 text-xs font-medium text-zinc-500">Ubah password (kosongkan jika tidak ingin mengganti)</p>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="password" class="mb-1.5 block text-sm font-medium text-zinc-700">Password Baru</label>
                                <input type="password" id="password" name="password" placeholder="Minimal 6 karakter"
                                       class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                            </div>
                            <div>
                                <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-zinc-700">Konfirmasi Password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru"
                                       class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end border-t border-zinc-100 pt-4">
                        <button type="submit" class="rounded-lg bg-zinc-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-zinc-800">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Ringkasan Akun -->
            <div class="h-fit rounded-2xl border border-zinc-200 bg-zinc-50/70 p-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-zinc-900 text-sm font-bold text-white">
                        {{ $initials ?: 'EL' }}
                    </div>
                    <div class="min-w-0">
                        <p class="truncate font-semibold text-zinc-900">{{ $user->name }}</p>
                        <p class="truncate text-xs text-zinc-500">{{ ucfirst($user->role) }}</p>
                    </div>
                </div>

                <dl class="mt-5 space-y-3 border-t border-zinc-200 pt-4 text-sm">
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-zinc-500">Username</dt>
                        <dd class="font-mono text-xs font-medium text-zinc-900">{{ $user->username }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-zinc-500">Total Peminjaman</dt>
                        <dd class="font-semibold tabular-nums text-zinc-900">{{ $totalBorrowings }}x</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
@endsection
