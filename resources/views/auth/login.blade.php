<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Peminjam - EquipLend</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <!-- Header Logo & Judul -->
        <div class="flex flex-col items-center text-center mb-7">
            <div class="w-14 h-14 rounded-full bg-slate-900 flex items-center justify-center text-white font-bold text-lg mb-4">
                EL
            </div>
            <h1 class="text-xl font-bold text-slate-900">Login Peminjam EquipLend</h1>
            <p class="text-sm text-slate-500 mt-1">Masuk untuk mengajukan dan memantau peminjaman barang</p>
        </div>

        <!-- Pesan Error Validasi -->
        @if ($errors->any())
            <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-3.5 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('status'))
            <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 p-3.5 text-sm text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        <!-- Form Login Peminjam -->
        <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Email / Username
                </label>
                <input
                    type="text"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="Masukkan email atau username"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-slate-900 focus:outline-none focus:ring-1 focus:ring-slate-900"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Kata Sandi (Password)
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    placeholder="Masukkan kata sandi"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-slate-900 focus:outline-none focus:ring-1 focus:ring-slate-900"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-xl bg-slate-900 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition cursor-pointer mt-2"
            >
                Masuk sebagai Peminjam
            </button>
        </form>

        <!-- Link Registrasi Peminjam Baru -->
        <div class="mt-6 pt-5 border-t border-slate-100 text-center text-sm text-slate-600">
            Belum punya akun peminjam?
            <a href="{{ url('/register') }}" class="font-semibold text-slate-900 hover:underline">
                Daftar Akun Baru
            </a>
        </div>
    </div>
</body>
</html>