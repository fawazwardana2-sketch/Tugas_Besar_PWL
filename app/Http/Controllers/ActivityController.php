<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ActivityController extends Controller
{
    private function visible(Request $request)
    {
        return Peminjaman::with(['item', 'user', 'pengembalian'])->when(! $request->user()->isAdmin(), fn ($q) => $q->where('user_id', $request->user()->id));
    }

    public function report(Request $request)
    {
        $request->validate(['start' => 'sometimes|required|date_format:Y-m-d', 'end' => 'sometimes|required|date_format:Y-m-d|after_or_equal:start']);
        $start = $request->input('start', today()->startOfMonth()->toDateString());
        $end = $request->input('end', today()->endOfMonth()->toDateString());
        $rows = $this->visible($request)->whereBetween('borrow_date', [$start, $end])->orderBy('borrow_date')->get();

        return view('report', compact('rows', 'start', 'end'));
    }

    public function calendar(Request $request)
    {
        $request->validate(['month' => 'nullable|date_format:Y-m']);
        $month = Carbon::parse(($request->month ?? today()->format('Y-m')).'-01');
        $rows = $this->visible($request)->whereIn('status', ['approved', 'borrowed'])
            ->whereDate('borrow_date', '<=', $month->copy()->endOfMonth())
            ->whereDate('due_date', '>=', $month)->orderBy('borrow_date')->get();

        return view('calendar', compact('rows', 'month'));
    }

    public function notifications(Request $request)
    {
        $rows = $this->visible($request)->where(function ($q) use ($request) {
            if ($request->user()->isAdmin()) {
                $q->where('status', 'pending');
            } else {
                $q->where('status', '!=', 'pending')->whereNull('read_at');
            }
            $q->orWhere(fn ($q) => $q->where('status', 'borrowed')->whereDate('due_date', '<=', today()->addDay()));
        })->latest('updated_at')->paginate(15);

        return view('notifications', compact('rows'));
    }

    public function markRead(Request $request)
    {
        $request->validate(['ids' => 'required|array', 'ids.*' => 'integer']);
        $request->user()->borrowings()->whereIn('id', $request->ids)->where('status', '!=', 'pending')->toBase()->update(['read_at' => now()]);

        return back()->with('success','Pembaruan ditandai dibaca. Pengingat tenggat tetap ditampilkan.');
    }
}
