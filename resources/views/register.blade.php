@extends('layouts.guest')

@section('title', 'Daftar Akun')

@section('content')
    <div class="flex min-h-[calc(100vh-11rem)] items-center justify-center bg-zinc-50/70 px-4 py-12">
        <div class="w-full max-w-md rounded-2xl border border-zinc-200 bg-white p-7 shadow-xs sm:p-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Buat akun EquipLend</h1>
                <p class="mt-1 text-sm text-zinc-500">Buat akun untuk mengajukan dan memantau peminjaman peralatan.</p>
            </div>

            <form action="{{ route('register.process') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium text-zinc-700">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autocomplete="name"
                           placeholder="Nama lengkap Anda"
                           class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 placeholder-zinc-400 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 @error('name') border-rose-500 @enderror">
                    @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="username" class="mb-1.5 block text-sm font-medium text-zinc-700">Username</label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" required autocomplete="username"
                               placeholder="Masukkan username"
                               class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 placeholder-zinc-400 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 @error('username') border-rose-500 @enderror">
                        @error('username') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-zinc-700">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                               placeholder="nama@gmail.com"
                               class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 placeholder-zinc-400 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 @error('email') border-rose-500 @enderror">
                        @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-zinc-700">Password</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required minlength="6" autocomplete="new-password"
                                   placeholder="Minimal 6 karakter"
                                   class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 pr-11 text-sm text-zinc-900 placeholder-zinc-400 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 @error('password') border-rose-500 @enderror">
                            <button type="button" onclick="togglePasswordField('password', this)"
                                    aria-label="Tampilkan atau sembunyikan password"
                                    title="Tampilkan/Sembunyikan Password"
                                    class="absolute inset-y-0 right-3 flex items-center text-zinc-400 hover:text-zinc-700">
                                <svg class="icon-eye h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg class="icon-eye-off hidden h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-zinc-700">Konfirmasi Password</label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6" autocomplete="new-password"
                                   placeholder="Ulangi password"
                                   class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 pr-11 text-sm text-zinc-900 placeholder-zinc-400 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                            <button type="button" onclick="togglePasswordField('password_confirmation', this)"
                                    aria-label="Tampilkan atau sembunyikan password"
                                    title="Tampilkan/Sembunyikan Password"
                                    class="absolute inset-y-0 right-3 flex items-center text-zinc-400 hover:text-zinc-700">
                                <svg class="icon-eye h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg class="icon-eye-off hidden h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="mt-2 w-full rounded-lg bg-zinc-900 py-2.5 text-sm font-semibold text-white transition hover:bg-zinc-800">
                    Daftar &amp; Masuk
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-zinc-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-zinc-900 underline underline-offset-4 hover:text-zinc-600">Masuk</a>
            </p>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function togglePasswordField(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input || !btn) return;
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        const eye = btn.querySelector('.icon-eye');
        const eyeOff = btn.querySelector('.icon-eye-off');
        if (eye) eye.classList.toggle('hidden', show);
        if (eyeOff) eyeOff.classList.toggle('hidden', !show);
    }
</script>
@endpush
