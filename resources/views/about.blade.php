<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us — EquipLend | Kelompok 3 UNJANI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        .bg-grid-pattern {
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-blue-600 selection:text-white">

    <!-- Toast Notification saat NIM disalin -->
    <div id="toast" class="fixed bottom-6 right-6 z-50 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none">
        <div class="bg-slate-900 text-white px-4 py-3 rounded-xl shadow-xl border border-slate-700 flex items-center gap-3 text-sm font-medium">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
            <span id="toast-message">NIM berhasil disalin!</span>
        </div>
    </div>

    <!-- Glassmorphism Sticky Navbar -->
    <nav class="sticky top-0 z-40 backdrop-blur-md bg-white/80 border-b border-slate-200/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex justify-between items-center">
            <a href="/" class="flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-extrabold text-sm flex items-center justify-center shadow-md shadow-blue-600/20 group-hover:scale-105 transition-transform">
                    EL
                </div>
                <div>
                    <span class="font-bold text-lg tracking-tight text-slate-900">EquipLend</span>
                    <span class="hidden sm:inline-block ml-2 text-[11px] font-mono px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 border border-slate-200">v1.0</span>
                </div>
            </a>

            <div class="flex items-center gap-2 sm:gap-6 text-sm font-medium">
                <a href="/" class="text-slate-600 hover:text-blue-600 px-3 py-1.5 rounded-lg transition-colors">Beranda</a>
                <a href="/about" class="text-blue-600 bg-blue-50/80 font-semibold px-3.5 py-1.5 rounded-lg border border-blue-100">About Us</a>
                <span class="hidden md:inline-flex items-center gap-1.5 text-xs font-mono text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Kelompok 3
                </span>
            </div>
        </div>
    </nav>

    <!-- Hero & Project Overview Section -->
    <header class="relative overflow-hidden bg-grid-pattern border-b border-slate-200/80">
        <div class="absolute inset-0 bg-gradient-to-b from-white/60 via-white/90 to-slate-50 pointer-events-none"></div>
        
        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 pt-12 pb-14">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-200/80 text-blue-700 text-xs font-semibold mb-5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    Tugas Besar Pemrograman Web Lanjut • UNJANI 2026
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 leading-tight mb-4">
                    Mengenal Tim di Balik <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">EquipLend</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-600 leading-relaxed">
                    <strong>EquipLend</strong> (<em>Equipment & Goods Lending Management System</em>) adalah platform manajemen inventaris dan sirkulasi peminjaman peralatan berbasis web yang dirancang oleh <strong>Kelompok 3</strong> Program Studi Informatika, Fakultas Sains dan Informatika, Universitas Jenderal Achmad Yani Cimahi.
                </p>
            </div>

            <!-- Bento Grid Arsitektur & Fitur Utama -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-10">
                <div class="bg-white/90 backdrop-blur-sm p-5 rounded-2xl border border-slate-200/90 shadow-sm hover:border-blue-300 transition-colors">
                    <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path></svg>
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm">Laravel REST API & Sanctum</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Arsitektur backend terstruktur dengan autentikasi berbasis token yang aman.</p>
                </div>

                <div class="bg-white/90 backdrop-blur-sm p-5 rounded-2xl border border-slate-200/90 shadow-sm hover:border-emerald-300 transition-colors">
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm">Sirkulasi Real-Time</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Pemantauan stok alat kantor, buku, dan fotografi beserta status tenggat (overdue).</p>
                </div>

                <div class="bg-white/90 backdrop-blur-sm p-5 rounded-2xl border border-slate-200/90 shadow-sm hover:border-indigo-300 transition-colors">
                    <div class="w-9 h-9 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm">Multi-Role Access</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Pemisahan hak akses antara Administrator (Pengelola Aset) dan Peminjam.</p>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Team Section -->
    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-12">
        
        <!-- Header Section + Filter Interaktif -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Struktur Tim Pengembang</h2>
                <p class="text-sm text-slate-500 mt-0.5">Klik pada nomor NIM untuk menyalin ke clipboard.</p>
            </div>

            <!-- Filter Pills -->
            <div class="inline-flex p-1 rounded-xl bg-slate-200/70 border border-slate-200 self-start">
                <button onclick="filterTeam('all', this)" class="filter-btn active px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-white text-slate-900 shadow-sm transition-all">
                    Semua (4)
                </button>
                <button onclick="filterTeam('backend', this)" class="filter-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition-all">
                    Backend & DB
                </button>
                <button onclick="filterTeam('frontend', this)" class="filter-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition-all">
                    Frontend & UI/UX
                </button>
            </div>
        </div>

        <!-- Grid Kartu Profil Anggota -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6" id="team-grid">
            
            <!-- Anggota 1: Fawaz -->
            <div data-category="backend" class="team-card group relative bg-white rounded-2xl border border-slate-200 p-6 sm:p-7 shadow-sm hover:shadow-xl hover:shadow-blue-900/5 hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-blue-500 to-cyan-500"></div>
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 text-white font-bold text-base flex items-center justify-center shadow-md shadow-blue-600/20 shrink-0 group-hover:scale-105 transition-transform">
                            MFRW
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Mochamad Fawaz Rizqi Wardana</h3>
                            <button onclick="copyNim('2550081108', 'Fawaz')" class="mt-1 inline-flex items-center gap-1.5 font-mono text-xs font-medium text-slate-600 hover:text-blue-600 bg-slate-100 hover:bg-blue-50 px-2.5 py-1 rounded-md transition-colors" title="Klik untuk menyalin NIM">
                                <span>NIM: 2550081108</span>
                                <svg class="w-3.5 h-3.5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/80">
                        Ketua & Backend Dev
                    </span>
                    <span class="text-xs font-medium text-slate-500">REST API Laravel & Autentikasi Sanctum</span>
                </div>
            </div>

            <!-- Anggota 2: Anisa -->
            <div data-category="backend" class="team-card group relative bg-white rounded-2xl border border-slate-200 p-6 sm:p-7 shadow-sm hover:shadow-xl hover:shadow-emerald-900/5 hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-emerald-500 to-teal-500"></div>
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-700 text-white font-bold text-base flex items-center justify-center shadow-md shadow-emerald-600/20 shrink-0 group-hover:scale-105 transition-transform">
                            ASL
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-emerald-600 transition-colors">Anisa Syawal Lina</h3>
                            <button onclick="copyNim('2550081072', 'Anisa')" class="mt-1 inline-flex items-center gap-1.5 font-mono text-xs font-medium text-slate-600 hover:text-emerald-600 bg-slate-100 hover:bg-emerald-50 px-2.5 py-1 rounded-md transition-colors" title="Klik untuk menyalin NIM">
                                <span>NIM: 2550081072</span>
                                <svg class="w-3.5 h-3.5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                        Database Specialist
                    </span>
                    <span class="text-xs font-medium text-slate-500">Perancangan ERD & Skema Database</span>
                </div>
            </div>

            <!-- Anggota 3: Giya -->
            <div data-category="frontend" class="team-card group relative bg-white rounded-2xl border border-slate-200 p-6 sm:p-7 shadow-sm hover:shadow-xl hover:shadow-indigo-900/5 hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-indigo-500 to-purple-500"></div>
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white font-bold text-base flex items-center justify-center shadow-md shadow-indigo-600/20 shrink-0 group-hover:scale-105 transition-transform">
                            GCM
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">Giya Cania Manggara</h3>
                            <button onclick="copyNim('2550081114', 'Giya')" class="mt-1 inline-flex items-center gap-1.5 font-mono text-xs font-medium text-slate-600 hover:text-indigo-600 bg-slate-100 hover:bg-indigo-50 px-2.5 py-1 rounded-md transition-colors" title="Klik untuk menyalin NIM">
                                <span>NIM: 2550081114</span>
                                <svg class="w-3.5 h-3.5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200/80">
                        Frontend Developer
                    </span>
                    <span class="text-xs font-medium text-slate-500">Antarmuka Web & Slicing UI</span>
                </div>
            </div>

            <!-- Anggota 4: Hafiz -->
            <div data-category="frontend" class="team-card group relative bg-white rounded-2xl border border-slate-200 p-6 sm:p-7 shadow-sm hover:shadow-xl hover:shadow-amber-900/5 hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-amber-500 to-orange-500"></div>
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 text-white font-bold text-base flex items-center justify-center shadow-md shadow-amber-600/20 shrink-0 group-hover:scale-105 transition-transform">
                            MHF
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-amber-600 transition-colors">Muhammad Hafiz Firasyan</h3>
                            <button onclick="copyNim('2550081097', 'Hafiz')" class="mt-1 inline-flex items-center gap-1.5 font-mono text-xs font-medium text-slate-600 hover:text-amber-600 bg-slate-100 hover:bg-amber-50 px-2.5 py-1 rounded-md transition-colors" title="Klik untuk menyalin NIM">
                                <span>NIM: 2550081097</span>
                                <svg class="w-3.5 h-3.5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/80">
                        UI/UX & QA Testing
                    </span>
                    <span class="text-xs font-medium text-slate-500">Desain Antarmuka & Pengujian CRUD</span>
                </div>
            </div>

        </div>

        <!-- Tech Stack Footer Banner -->
        <div class="mt-12 bg-slate-900 rounded-2xl p-6 sm:p-8 text-white flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-lg">
            <div>
                <span class="text-xs font-mono uppercase tracking-wider text-blue-400">Tech Stack & Architecture</span>
                <h3 class="text-lg font-bold mt-1">Dibangun dengan Ekosistem Web Modern</h3>
                <p class="text-sm text-slate-400 mt-1">Memenuhi standar modul Login, Profil User, Dashboard, CRUD Peminjaman, dan REST API.</p>
            </div>
            <div class="flex flex-wrap gap-2 font-mono text-xs">
                <span class="px-3 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-rose-400">Laravel 13</span>
                <span class="px-3 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-sky-400">Tailwind CSS</span>
                <span class="px-3 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-emerald-400">REST API</span>
                <span class="px-3 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-amber-400">Sanctum Auth</span>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-200 bg-white py-6 mt-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-slate-500">
            <p>© 2026 <strong>EquipLend</strong> — Kelompok 3 Pemrograman Web Lanjut.</p>
            <p>Informatika • Fakultas Sains dan Informatika • UNJANI Cimahi</p>
        </div>
    </footer>

    <!-- Script Interaktif (Filter & Copy NIM) -->
    <script>
        function copyNim(nim, nama) {
            navigator.clipboard.writeText(nim);
            const toast = document.getElementById('toast');
            const msg = document.getElementById('toast-message');
            msg.textContent = `NIM ${nama} (${nim}) berhasil disalin!`;
            toast.classList.remove('translate-y-20', 'opacity-0');
            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 2500);
        }

        function filterTeam(category, btn) {
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('bg-white', 'text-slate-900', 'shadow-sm');
                b.classList.add('text-slate-600');
            });
            btn.classList.add('bg-white', 'text-slate-900', 'shadow-sm');
            btn.classList.remove('text-slate-600');

            document.querySelectorAll('.team-card').forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>