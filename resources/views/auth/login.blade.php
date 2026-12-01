<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Sistem EquipLend</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <!-- Header Logo & Judul -->
        <div class="flex flex-col items-center text-center mb-7">
            <div class="w-14 h-14 rounded-full bg-slate-200 flex items-center justify-center text-slate-700 font-bold text-lg mb-4">
                EL
            </div>
            <h1 class="text-xl font-bold text-slate-900">Login Sistem EquipLend</h1>
            <p class="text-xs text-slate-500 mt-1">Masukkan akun Anda untuk melanjutkan ke sistem</p>
        </div>

        <div id="loginAlert" class="hidden mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-xs text-red-700"></div>

        <form id="loginForm" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email / Username</label>
                <input type="text" id="email" required placeholder="Masukkan email atau username"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-slate-800">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi (Password)</label>
                <input type="password" id="password" required placeholder="Masukkan kata sandi"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-slate-800">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Role Akun</label>
                <select id="role" required
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-slate-800">
                    <option value="">Pilih role akun</option>
                    <option value="admin">Admin (Pengelola Aset / Laboran)</option>
                    <option value="peminjam">Peminjam (Mahasiswa / Karyawan)</option>
                </select>
            </div>

            <button type="submit" id="btnLogin"
                    class="w-full bg-slate-900 hover:bg-slate-800 text-white font-medium text-sm py-2.5 rounded-lg transition mt-2">
                Masuk ke Aplikasi
            </button>
        </form>

        <p class="text-center text-xs text-slate-500 mt-6">
            Belum memiliki akun peminjam?
            <a href="{{ route('register') }}" class="font-semibold text-slate-900 hover:underline">Daftar di sini</a>
        </p>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            const alertBox = document.getElementById('loginAlert');
            const btn = document.getElementById('btnLogin');
            alertBox.classList.add('hidden');
            btn.disabled = true;
            btn.textContent = 'Memproses...';

            const payload = {
                email: document.getElementById('email').value,
                password: document.getElementById('password').value,
                role: document.getElementById('role').value,
            };

            try {
                // Terhubung ke endpoint POST /api/v1/login (Laravel Sanctum)
                const res = await fetch('/api/v1/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload)
                });

                if (res.ok) {
                    const data = await res.json();
                    localStorage.setItem('equiplend_token', data.token || data.access_token || 'demo-token');
                    localStorage.setItem('equiplend_user', JSON.stringify(data.user || {
                        name: payload.email.split('@')[0],
                        email: payload.email,
                        role: payload.role
                    }));
                    window.location.href = "{{ route('dashboard') }}";
                    return;
                }

                // Fallback simulasi lokal apabila endpoint API backend belum dibuat
                if (res.status === 404) {
                    localStorage.setItem('equiplend_token', 'simulasi-token-kelompok3');
                    localStorage.setItem('equiplend_user', JSON.stringify({
                        name: payload.email.split('@')[0],
                        email: payload.email,
                        role: payload.role
                    }));
                    window.location.href = "{{ route('dashboard') }}";
                    return;
                }

                const errData = await res.json().catch(() => ({}));
                throw new Error(errData.message || 'Email atau kata sandi salah.');
            } catch (err) {
                alertBox.textContent = err.message;
                alertBox.classList.remove('hidden');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Masuk ke Aplikasi';
            }
        });
    </script>
</body>
</html>