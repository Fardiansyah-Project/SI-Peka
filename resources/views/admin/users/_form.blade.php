@php
    $isEdit = isset($user);
    $validationAttempted = $errors->any();
@endphp

@if ($errors->any())
    <div class="mb-5 rounded-xl bg-red-50 p-3 text-sm text-red-700" role="alert">
        <p class="font-semibold">Periksa kembali data yang Anda masukkan.</p>
        <ul class="mt-2 list-inside list-disc space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-4">
    <label for="name-input" class="block text-sm font-semibold">
        Nama lengkap
        <input id="name-input" type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required
            maxlength="255" placeholder="Masukkan nama lengkap"
            aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
            @error('name') aria-describedby="name-error" @enderror
            @class([
                'mt-1.5 w-full rounded-xl border px-4 py-3 font-normal outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-100',
                'border-red-500' => $errors->has('name'),
                'border-green-500' => $validationAttempted && !$errors->has('name'),
                'border-slate-200' => !$validationAttempted,
            ])>
        @error('name')
            <span id="name-error" class="mt-1 block text-xs font-medium text-red-600" role="alert">{{ $message }}</span>
        @enderror
    </label>

    <label for="email-input" class="block text-sm font-semibold">
        Email
        <input id="email-input" type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required
            maxlength="255" placeholder="contoh@stmikadhiguna.ac.id"
            aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
            @error('email') aria-describedby="email-error" @enderror
            @class([
                'mt-1.5 w-full rounded-xl border px-4 py-3 font-normal outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-100',
                'border-red-500' => $errors->has('email'),
                'border-green-500' => $validationAttempted && !$errors->has('email'),
                'border-slate-200' => !$validationAttempted,
            ])>
        @error('email')
            <span id="email-error" class="mt-1 block text-xs font-medium text-red-600" role="alert">{{ $message }}</span>
        @enderror
    </label>

    <label for="password-input" class="block text-sm font-semibold">
        {{ $isEdit ? 'Kata sandi baru' : 'Kata sandi' }}
        @if ($isEdit)
            <span class="font-normal text-slate-500">(opsional, kosongkan jika tidak ingin mengubah)</span>
        @else
            <span class="font-normal text-slate-500">(minimal 8 karakter)</span>
        @endif
        <input id="password-input" type="password" name="password" {{ $isEdit ? '' : 'required' }}
            autocomplete="new-password" placeholder="{{ $isEdit ? 'Biarkan kosong jika tetap' : 'Minimal 8 karakter' }}"
            aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
            @error('password') aria-describedby="password-error" @enderror
            @class([
                'mt-1.5 w-full rounded-xl border px-4 py-3 font-normal outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-100',
                'border-red-500' => $errors->has('password'),
                'border-slate-200' => !$errors->has('password'),
            ])>
        @error('password')
            <span id="password-error" class="mt-1 block text-xs font-medium text-red-600"
                role="alert">{{ $message }}</span>
        @enderror
    </label>

    <label for="password-confirmation-input" class="block text-sm font-semibold">
        Konfirmasi kata sandi
        <input id="password-confirmation-input" type="password" name="password_confirmation"
            {{ $isEdit ? '' : 'required' }} autocomplete="new-password" placeholder="Ulangi kata sandi"
            class="mt-1.5 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-100">
    </label>
</div>

<div class="mt-6 flex flex-wrap items-center gap-3">
    <button type="submit"
        class="rounded-xl bg-[#174b9b] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#123b7d]">
        {{ $submitLabel }}
    </button>
    <a href="{{ route('admin.users.index') }}"
        class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
        Batal
    </a>
</div>
