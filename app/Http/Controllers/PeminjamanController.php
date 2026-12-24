<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanStatusRequest;
use App\Models\Peminjaman;
use App\Models\User;
use App\Services\LoanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $baseQuery = Peminjaman::query();

        if (! $user->isAdmin()) {
            $baseQuery->where('user_id', $user->id);
        }

        $summary = [
            'total' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'active' => (clone $baseQuery)->whereIn('status', ['approved', 'borrowed'])->count(),
            'overdue' => (clone $baseQuery)->where('status', 'borrowed')->whereDate('due_date', '<', today())->count(),
            'returned' => (clone $baseQuery)->where('status', 'returned')->count(),
        ];

        $query = Peminjaman::with(['user', 'item', 'pengembalian']);

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('transaction_code', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('item', function ($iq) use ($search) {
                        $iq->where('nama_barang', 'like', "%{$search}%")
                            ->orWhere('kategori', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $status = $request->string('status')->toString();
            if ($status === 'overdue') {
                $query->where('status', 'borrowed')->whereDate('due_date', '<', today());
            } else {
                $query->where('status', $status);
            }
        }

        $borrowings = $query->latest()->orderByDesc('id')->paginate(12)->withQueryString();

        return view('peminjaman.index', compact('borrowings', 'summary'));
    }

    public function availability(Request $request)
    {
        $data = $request->validate(['borrow_date' => 'required|date_format:Y-m-d|after_or_equal:today', 'due_date' => 'required|date_format:Y-m-d|after_or_equal:borrow_date|before:9999-12-31']);

        return Item::with(['borrowings' => fn ($q) => $q->whereIn('status', LoanService::ACTIVE)])->get()->mapWithKeys(fn ($item) => [$item->id => app(LoanService::class)->available($item, $data['borrow_date'], $data['due_date'])]);
    }

    public function create(Request $request)
    {
        $items = Item::orderBy('kategori')->orderBy('nama_barang')->get();
        $users = Auth::user()->isAdmin() ? User::orderBy('name')->get() : collect();
        $selectedItemId = $request->query('item_id');
        $borrowDate = $request->query('borrow_date', date('Y-m-d'));
        $dueDate = $request->query('due_date', date('Y-m-d', strtotime('+3 days')));

        return view('peminjaman.create', compact('items', 'users', 'selectedItemId', 'borrowDate', 'dueDate'));
    }

    public function store(StoreLoanRequest $request, LoanService $service)
    {
        $data = $request->validated();
        $loan = $service->submit($data, $request->user());

        return redirect()->route('peminjaman.show', $loan)->with('success', 'Pengajuan terkirim. Menunggu persetujuan admin.');
    }

    public function show(Peminjaman $peminjaman)
    {
        $user = Auth::user();
        if (! $user->isAdmin() && $peminjaman->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki izin melihat bukti peminjaman ini.');
        }

        $peminjaman->load(['user', 'item', 'pengembalian']);

        return view('peminjaman.show', compact('peminjaman'));
    }

    public function updateStatus(UpdateLoanStatusRequest $request, Peminjaman $peminjaman, LoanService $service)
    {
        if (! $request->user()->isAdmin()) {
            return back()->with('error', 'Hanya admin yang dapat mengubah status.');
        }
        $data = $request->validated();
        $loan = $service->change($peminjaman, $data);

        return back()->with('success', 'Status transaksi diperbarui.');
    }

    public function destroy(Request $request, Peminjaman $peminjaman, LoanService $service)
    {
        $service->cancel($peminjaman, $request->user());

        return redirect()->route('peminjaman.index')->with('success','Pengajuan dibatalkan.');
    }
}
