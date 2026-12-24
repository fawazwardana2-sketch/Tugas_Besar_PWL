<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanStatusRequest;
use App\Models\Peminjaman;
use App\Services\LoanService;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['pengembalian', 'user:id,name,nim,email', 'item:id,kode_barang,nama_barang,kategori,photo']);

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        return response()->json([
            'data' => $query->latest()->get(),
        ]);
    }

    public function store(StoreLoanRequest $request, LoanService $service)
    {
        $data = $request->validated();
        $loan = $service->submit($data, $request->user());

        return response()->json(['message' => 'Pengajuan berhasil dikirim.', 'data' => $loan->load(['user:id,name,nim', 'item'])], 201);
    }

    public function updateStatus(UpdateLoanStatusRequest $request, Peminjaman $peminjaman, LoanService $service)
    {
        if (! $request->user()->isAdmin()) {
            abort(403);
        }
        $data = $request->validated();
        $loan = $service->change($peminjaman, $data);

        return response()->json(['message' => 'Status diperbarui.', 'data' => $loan->load(['user:id,name,nim', 'item'])]);
    }

    public function destroy(Request $request, Peminjaman $peminjaman, LoanService $service)
    {
        $service->cancel($peminjaman, $request->user());

        return response()->json(['message' => 'Pengajuan dibatalkan.']);
    }
}
