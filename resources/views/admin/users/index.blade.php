@extends('layouts.app')
@section('title', 'Kelola User')
@section('content')
    <section class="mx-auto max-w-7xl px-6 py-10">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-700">PANEL AKADEMIK</p>
                <h1 class="mt-1 text-3xl font-black">Kelola User</h1>
                <p class="mt-2 text-slate-500">Tambah, perbarui, dan kelola akun pengguna sistem.</p>
            </div>
            <a href="{{ route('admin.users.create') }}"
                class="inline-flex items-center justify-center rounded-xl bg-[#174b9b] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#123b7d]">
                + Tambah User
            </a>
        </div>

        @if (session('success'))
            <div class="mt-5 rounded-xl bg-emerald-50 p-3 text-sm text-emerald-800" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mt-5 rounded-xl bg-rose-50 p-3 text-sm text-rose-700" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-sm text-slate-500">Total user</p>
                <p class="mt-2 text-3xl font-black text-blue-700">{{ $total }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-sm text-slate-500">Pernah login</p>
                <p class="mt-2 text-3xl font-black text-emerald-700">{{ $loggedInCount }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-sm text-slate-500">Belum pernah login</p>
                <p class="mt-2 text-3xl font-black text-slate-600">{{ $neverLoggedInCount }}</p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}"
            class="mt-8 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:flex-row">
            <input name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..."
                class="flex-1 rounded-xl border border-slate-200 px-4 py-2.5 outline-none focus:border-blue-600">
            <button class="rounded-xl bg-[#174b9b] px-5 py-2.5 font-bold text-white hover:bg-[#123b7d]">Terapkan</button>
            @if (request()->filled('q'))
                <a href="{{ route('admin.users.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            @endif
        </form>

        <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-4">Nama</th>
                            <th class="px-5 py-4">Email</th>
                            <th class="px-5 py-4">Terakhir Login</th>
                            <th class="px-5 py-4">Dibuat</th>
                            <th class="px-5 py-4">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($users as $user)
                            @php($isCurrentUser = auth()->user()?->is($user))
                            <tr>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <strong class="text-slate-900">{{ $user->name }}</strong>
                                        @if ($isCurrentUser)
                                            <span
                                                class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700">
                                                Akun Anda
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-slate-600">{{ $user->email }}</td>
                                <td class="px-5 py-4 text-slate-600">
                                    @if ($user->last_login_at)
                                        <span class="block font-medium text-slate-700">
                                            {{ $user->last_login_at->format('d M Y, H:i') }}
                                        </span>
                                        <span class="block text-xs text-slate-400">
                                            {{ $user->last_login_at->locale('id')->diffForHumans() }}
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-500">
                                            Belum pernah login
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-slate-500">{{ $user->created_at?->format('d M Y') ?? '-' }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('admin.users.edit', $user) }}"
                                            class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Edit
                                        </a>
                                        @if ($isCurrentUser)
                                            <button type="button" disabled aria-disabled="true"
                                                title="Anda tidak dapat menghapus akun Anda sendiri"
                                                class="cursor-not-allowed rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-400">
                                                Hapus
                                            </button>
                                        @else
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                                onsubmit="return confirm('Hapus user {{ addslashes($user->name) }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center text-slate-500">
                                    Belum ada user yang cocok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-5 py-4">{{ $users->links() }}</div>
        </div>
    </section>
@endsection
