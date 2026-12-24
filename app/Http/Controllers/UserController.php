<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if (! Auth::user()->isAdmin()) {
            abort(403, 'Hanya Admin yang dapat mengelola data pengguna.');
        }

        $q = trim((string) $request->query('q', ''));
        $role = trim((string) $request->query('role', ''));

        $query = User::withCount('borrowings');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('username', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('nim', 'like', "%{$q}%");
            });
        }

        if (in_array($role, ['admin', 'peminjam'], true)) {
            $query->where('role', $role);
        }

        $users = $query->orderByDesc('role')->orderBy('name')->paginate(12)->withQueryString();

        return view('users.index', compact('users', 'q', 'role'));
    }

    public function updateRole(Request $request, User $user)
    {
        if (! Auth::user()->isAdmin()) {
            abort(403, 'Hanya Admin yang dapat mengubah peran pengguna.');
        }

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
        }

        $data = $request->validate([
            'role' => ['required', 'in:admin,peminjam'],
        ]);

        $user->update(['role' => $data['role']]);

        return back()->with('success', "Peran {$user->name} berhasil diubah menjadi ".ucfirst($data['role']).'.');
    }

    public function destroy(User $user)
    {
        if (! Auth::user()->isAdmin()) {
            abort(403, 'Hanya Admin yang dapat menghapus pengguna.');
        }

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        return DB::transaction(function () use ($user) {
            $user = User::lockForUpdate()->findOrFail($user->id);
            if ($user->borrowings()->whereIn('status', ['pending', 'approved', 'borrowed'])->exists()) {
                return back()->with('error', 'Pengguna masih memiliki pengajuan atau pinjaman aktif.');
            }
            $user->tokens()->delete();
            $user->delete();

            return back()->with('success', "Akun {$user->name} berhasil diarsipkan.");
        });
    }
}
