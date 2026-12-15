@extends('layouts.app')
@section('title', 'Edit User')
@section('content')
    <section class="mx-auto max-w-2xl px-6 py-10">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-700">MANAJEMEN USER</p>
                <h1 class="mt-1 text-3xl font-black">Edit User</h1>
                <p class="mt-2 text-slate-500">Perbarui data akun {{ $user->name }}.</p>
            </div>
            <a href="{{ route('admin.users.index') }}"
                class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">
                ← Kembali
            </a>
        </div>

        <div class="mt-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')
                @include('admin.users._form', ['user' => $user, 'submitLabel' => 'Perbarui User'])
            </form>
        </div>
    </section>
@endsection
