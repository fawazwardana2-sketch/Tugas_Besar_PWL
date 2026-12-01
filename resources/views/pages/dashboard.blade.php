@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Header Dashboard -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200 pb-5">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Dashboard Ringkasan Inventaris</h1>
            <p class="text-sm text-slate-500 mt-1">Pantau status barang dan sirkulasi peminjaman secara cepat</p>
        </div>
        <button onclick="loadDashboardData()"
                class="self-start sm:self-auto px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-sm font-medium text-slate-700 transition">
            Refresh Data
        </button>
    </div>

    <!-- 4 Kartu Statistik Ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Total Barang</p>
            <p id="statTotal" class="text-3xl font-bold text-slate-900 mt-2">24 Unit</p>
            <p class="text-xs text-slate-400 mt-1">Seluruh inventaris terdaftar</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Barang Tersedia</p>
            <p id="statAvailable" class="text-3xl font-bold text-emerald-600 mt-2">18 Unit</p>
            <p class="text-xs text-slate-400 mt-1">Siap untuk dipinjam</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Sedang Dipinjam</p>
            <p id="statBorrowed" class="text-3xl font-bold text-blue-600 mt-2">5 Unit</p>
            <p class="text-xs text-slate-400 mt-1">Peminjaman aktif berjalan</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Terlambat (Overdue)</p>
            <p id="statOverdue" class="text-3xl font-bold text-red-600 mt-2">1 Unit</p>
            <p class="text-xs text-slate-400 mt-1">Melewati batas tenggat</p>
        </div>
    </div>

    <!-- Tabel 5 Transaksi Terbaru & Statistik Kategori Barang -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Tabel 5 Transaksi Peminjaman Terbaru -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900 text-sm">5 Transaksi Peminjaman Terbaru</h2>
                <a href="{{ route('peminjaman') }}" class="text-xs font-medium text-slate-700 hover:text-slate-900">
                    Lihat Semua Data &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3">Kode TRX</th>
                            <th class="px-5 py-3">Nama Peminjam</th>
                            <th class="px-5 py-3">Nama Barang</th>
                            <th class="px-5 py-3">Tenggat</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody id="recentTrxBody" class="divide-y divide-slate-100">
                        <!-- Diisi otomatis oleh JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Statistik Kategori Barang -->
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-900 text-sm mb-4">Statistik Kategori Barang</h2>
            <div id="categoryStatsContainer" class="space-y-4">
                <!-- Diisi otomatis oleh JavaScript -->
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const DUMMY_TRANSACTIONS = [
        { code: 'TRX-001', borrower: 'Rizky Pratama', item: 'Kamera Sony A6400', due: '2026-12-05', status: 'Dipinjam' },
        { code: 'TRX-002', borrower: 'Siti Nurhaliza', item: 'Proyektor Epson EB-X500', due: '2026-12-04', status: 'Pending' },
        { code: 'TRX-003', borrower: 'Dimas Anggara', item: 'Buku Clean Code', due: '2026-11-29', status: 'Terlambat' },
        { code: 'TRX-004', borrower: 'Nadia Putri', item: 'Tripod Takara ECO-193A', due: '2026-12-06', status: 'Disetujui' },
        { code: 'TRX-005', borrower: 'Fajar Ramadhan', item: 'Printer Thermal Epson', due: '2026-12-01', status: 'Dikembalikan' },
    ];

    const DUMMY_CATEGORIES = [
        { name: 'Buku', count: 10, total: 24 },
        { name: 'Alat Kantor', count: 8, total: 24 },
        { name: 'Fotografi', count: 6, total: 24 },
    ];

    function badgeStyle(status) {
        const map = {
            'Pending': 'bg-amber-100 text-amber-800',
            'Disetujui': 'bg-blue-100 text-blue-800',
            'Dipinjam': 'bg-indigo-100 text-indigo-800',
            'Terlambat': 'bg-red-100 text-red-800',
            'Dikembalikan': 'bg-emerald-100 text-emerald-800',
        };
        return map[status] || 'bg-slate-100 text-slate-700';
    }

    function renderDashboard(transactions, categories) {
        const tbody = document.getElementById('recentTrxBody');
        tbody.innerHTML = transactions.slice(0, 5).map(t => `
            <tr class="hover:bg-slate-50">
                <td class="px-5 py-3.5 font-mono text-xs font-semibold text-slate-700">${t.code}</td>
                <td class="px-5 py-3.5 font-medium text-slate-800">${t.borrower}</td>
                <td class="px-5 py-3.5 text-slate-600">${t.item}</td>
                <td class="px-5 py-3.5 text-slate-500 text-xs">${t.due}</td>
                <td class="px-5 py-3.5">
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium ${badgeStyle(t.status)}">
                        ${t.status}
                    </span>
                </td>
            </tr>
        `).join('');

        const catBox = document.getElementById('categoryStatsContainer');
        catBox.innerHTML = categories.map(c => {
            const pct = Math.round((c.count / c.total) * 100);
            return `
                <div>
                    <div class="flex justify-between text-xs font-medium mb-1.5">
                        <span class="text-slate-700">${c.name}</span>
                        <span class="text-slate-500">${c.count} Unit (${pct}%)</span>
                    </div>
                    <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-slate-900 rounded-full" style="width: ${pct}%"></div>
                    </div>
                </div>
            `;
        }).join('');
    }

    async function loadDashboardData() {
        const token = localStorage.getItem('equiplend_token');
        try {
            const [itemRes, trxRes] = await Promise.all([
                fetch('/api/v1/items', { headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token } }),
                fetch('/api/v1/borrowings', { headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token } })
            ]);

            if (itemRes.ok && trxRes.ok) {
                const items = (await itemRes.json()).data || [];
                const trxs = (await trxRes.json()).data || [];
                // Update angka real jika backend sudah aktif
                document.getElementById('statTotal').textContent = items.length + ' Unit';
                renderDashboard(trxs, DUMMY_CATEGORIES);
                return;
            }
        } catch (e) {}

        // Render dummy preview jika backend API belum siap
        renderDashboard(DUMMY_TRANSACTIONS, DUMMY_CATEGORIES);
    }

    document.addEventListener('DOMContentLoaded', loadDashboardData);
</script>
@endpush