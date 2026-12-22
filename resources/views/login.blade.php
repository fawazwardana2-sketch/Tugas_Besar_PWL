@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="flex min-h-[calc(100vh-11rem)] items-center justify-center bg-zinc-50/70 px-4 py-12">
        <div class="w-full max-w-md rounded-2xl border border-zinc-200 bg-white p-7 shadow-sm sm:p-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Masuk ke EquipLend</h1>
                <p class="mt-1 text-sm text-zinc-500">Lanjutkan untuk mengajukan peminjaman atau mengelola inventaris.</p>
            </div>

            <form action="{{ route('login.process') }}" method="POST" class="space-y-4" id="loginForm">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-zinc-700">Email atau Username</label>
                    <input type="text" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           placeholder="username / nama@gmail.com"
                           class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 placeholder-zinc-400 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 @error('email') border-rose-500 @enderror">
                    @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-zinc-700">Password</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required autocomplete="current-password"
                               placeholder="Masukkan password"
                               class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 pr-11 text-sm text-zinc-900 placeholder-zinc-400 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 @error('password') border-rose-500 @enderror">
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-3 flex items-center text-zinc-400 hover:text-zinc-700" title="Tampilkan/Sembunyikan Password">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <label class="inline-flex cursor-pointer items-center gap-2 pt-1 text-xs text-zinc-600">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900">
                    <span>Ingat saya</span>
                </label>

                <button type="submit" class="w-full rounded-lg bg-zinc-900 py-2.5 text-sm font-semibold text-white transition hover:bg-zinc-800">
                    Masuk
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-zinc-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-zinc-900 underline underline-offset-4 hover:text-zinc-600">Daftar</a>
            </p>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function togglePassword() {
        const input = document.getElementById('password');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
@endpush
