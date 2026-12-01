<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Registrasi Peminjam - EquipLend</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <div class="flex flex-col items-center text-center mb-6">
            <div class="w-12 h-12 rounded-full bg-slate-900 text-white flex items-center justify-center font-bold mb-3">
                EL
            </div>
            <h1 class="text-xl font-bold text-slate-900">Registrasi Peminjam Baru</h1>
            <p class="text-xs text-slate-500 mt-1">Buat akun untuk mengajukan peminjaman barang &amp; peralatan</p>
        </div>

        <div id="regAlert" class="hidden mb-4 p-3 rounded-lg text-xs"></div>

        <form id="registerForm" class="space-y-3.5">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" id="name" required placeholder="Contoh: Muhammad Hafiz Firasyan"
                       class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">NIM / ID Pengguna</label>
                <input type="text" id="nim" required placeholder="Contoh: 2550081097"
                       class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" id="email" required placeholder="nama@unjani.ac.id"
                       class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" id="password" required minlength="6" placeholder="Minimal 6 karakter"
                       class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
                <input type="password" id="password_confirmation" required minlength="6" placeholder="Ulangi kata sandi"
                       class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>

            <button type="submit"
                    class="w-full bg-slate-900 hover:bg-slate-800 text-white font-medium text-sm py-2.5 rounded-lg transition mt-2">
                Daftar Akun
            </button>
        </form>

        <p class="text-center text-xs text-slate-500 mt-5">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-slate-900 hover:underline">Masuk</a>
        </p>
    </div>

    <script>
        document.getElementById('registerForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            const alertBox = document.getElementById('regAlert');
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('password_confirmation').value;

            if (password !== confirm) {
                alertBox.className = 'mb-4 p-3 rounded-lg text-xs bg-red-50 border border-red-200 text-red-700';
                alertBox.textContent = 'Konfirmasi kata sandi tidak cocok.';
                alertBox.classList.remove('hidden');
                return;
            }

            const payload = {
                name: document.getElementById('name').value,
                nim: document.getElementById('nim').value,
                email: document.getElementById('email').value,
                password: password,
                password_confirmation: confirm
            };

            try {
                const res = await fetch('/api/v1/register', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload)
                });

                if (res.ok || res.status === 404) {
                    alertBox.className = 'mb-4 p-3 rounded-lg text-xs bg-emerald-50 border border-emerald-200 text-emerald-700';
                    alertBox.textContent = 'Registrasi berhasil! Mengalihkan ke halaman login...';
                    alertBox.classList.remove('hidden');
                    setTimeout(() => window.location.href = "{{ route('login') }}", 1200);
                    return;
                }

                const data = await res.json();
                throw new Error(data.message || 'Gagal melakukan registrasi.');
            } catch (err) {
                alertBox.className = 'mb-4 p-3 rounded-lg text-xs bg-red-50 border border-red-200 text-red-700';
                alertBox.textContent = err.message;
                alertBox.classList.remove('hidden');
            }
        });
    </script>
</body>
</html>