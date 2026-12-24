@extends('layouts.app')

@section('title', 'Pengguna')
@section('page-title', 'Data Pengguna')
@section('page-subtitle', 'Kelola akun admin dan peminjam yang terdaftar di EquipLend')

@section('content')
    <div class="rounded-2xl border border-zinc-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-zinc-100 p-5 lg:flex-row lg:items-center lg:justify-between">
            <form method="GET" action="{{ route('users.index') }}" class="flex flex-1 flex-wrap gap-2 lg:max-w-xl">
                <input type="text" name="q" value="{{ $q }}"
                       placeholder="Cari nama, username, atau email..."
                       class="min-w-[200px] flex-1 rounded-xl border border-zinc-200 bg-zinc-50 px-3.5 py-2 text-sm text-zinc-800 placeholder-zinc-400 focus:border-zinc-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-zinc-900/15">
                <select name="role" class="rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2 text-sm text-zinc-700 focus:border-zinc-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-zinc-900/15">
                    <option value="">Semua Peran</option>
                    <option value="admin" @selected($role === 'admin')>Admin</option>
                    <option value="peminjam" @selected($role === 'peminjam')>Peminjam</option>
                </select>
                <button type="submit" class="rounded-xl border border-zinc-200 bg-white px-4 py-2 text-sm font-semibold text-zinc-700 hover:bg-zinc-50">Filter</button>
                @if ($q !== '' || $role !== '')
                    <a href="{{ route('users.index') }}" class="rounded-xl px-3 py-2 text-sm font-medium text-zinc-500 hover:text-zinc-700">Reset</a>
                @endif
            </form>

            <span class="text-xs font-medium text-zinc-500">{{ $users->total() }} pengguna</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-100 text-left text-sm">
                <thead class="bg-zinc-50/80 text-[11px] font-bold uppercase tracking-wider text-zinc-500">
                    <tr>
                        <th class="px-6 py-3">Pengguna</th>
                        <th class="px-6 py-3">Username</th>
                        <th class="px-6 py-3 text-center">Peran</th>
                        <th class="px-6 py-3 text-center">Peminjaman</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($users as $user)
                        @php
                            $isSelf = $user->id === auth()->id();
                            $initials = collect(explode(' ', $user->name))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
                        @endphp
                        <tr class="transition hover:bg-zinc-50/70">
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $user->isAdmin() ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-700' }} text-xs font-bold">
                                        {{ $initials ?: 'EL' }}
                                    </span>
                                    <div>
                                        <p class="font-semibold text-zinc-900">
                                            {{ $user->name }}
                                            @if ($isSelf)
                                                <span class="ml-1 text-[11px] font-normal text-zinc-400">(Anda)</span>
                                            @endif
                                        </p>
                                        <p class="text-xs text-zinc-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 font-mono text-xs text-zinc-600">{{ $user->username }}</td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-center">
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200 bg-zinc-50 px-2.5 py-0.5 text-xs font-medium text-zinc-700">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $user->isAdmin() ? 'bg-zinc-900' : 'bg-emerald-500' }}"></span>
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-center">
                                <span class="inline-flex items-center rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-semibold tabular-nums text-zinc-700">
                                    {{ $user->borrowings_count }}x
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                @if ($isSelf)
                                    <a href="{{ route('profile.edit') }}" class="rounded-lg border border-zinc-200 bg-white px-3 py-1.5 text-xs font-medium text-zinc-700 hover:bg-zinc-50">Edit Profil</a>
                                @else
                                    <div class="inline-flex items-center gap-2">
                                        <form action="{{ route('users.role', $user) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="role" value="{{ $user->isAdmin() ? 'peminjam' : 'admin' }}">
                                            <button type="submit" class="rounded-lg bg-zinc-100 px-3 py-1.5 text-xs font-semibold text-zinc-900 hover:bg-zinc-200">
                                                {{ $user->isAdmin() ? 'Jadikan Peminjam' : 'Jadikan Admin' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('users.destroy', $user) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus akun {{ addslashes($user->name) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">Hapus</button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-zinc-500">
                                Tidak ada pengguna ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{ $users->links() }}
@endsection
