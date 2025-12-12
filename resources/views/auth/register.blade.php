@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl space-y-4 text-white">
    <div>
        <p class="badge badge-muted">Membership</p>
        <h1 class="text-3xl font-semibold">Daftar AZCook</h1>
        <p class="text-sm text-white/70">Akses penuh untuk menulis resep, kelola komentar & simpan bookmark.</p>
    </div>
    <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data" class="grid gap-5 rounded-3xl border border-white/10 bg-white/5 p-6 shadow-[var(--shadow-soft)] md:grid-cols-2">
        @csrf
        <div class="md:col-span-1">
            <label for="name" class="text-xs font-semibold uppercase text-white/70">Nama Lengkap</label>
            <input id="name" type="text" name="name" class="input mt-2" value="{{ old('name') }}" required>
        </div>
        <div class="md:col-span-1">
            <label for="username" class="text-xs font-semibold uppercase text-white/70">Username (opsional)</label>
            <input id="username" type="text" name="username" class="input mt-2" value="{{ old('username') }}">
        </div>
        <div class="md:col-span-2">
            <label for="email" class="text-xs font-semibold uppercase text-white/70">Email</label>
            <input id="email" type="email" name="email" class="input mt-2" value="{{ old('email') }}" required>
        </div>
        <div>
            <label for="password" class="text-xs font-semibold uppercase text-white/70">Password</label>
            <input id="password" type="password" name="password" class="input mt-2" required>
        </div>
        <div>
            <label for="password_confirmation" class="text-xs font-semibold uppercase text-white/70">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="input mt-2" required>
        </div>
        <div class="md:col-span-2">
            <label for="avatar" class="text-xs font-semibold uppercase text-white/70">Foto Profil (opsional)</label>
            <input id="avatar" type="file" name="avatar" class="input mt-2" accept="image/*">
        </div>
        <div class="md:col-span-2">
            <button class="btn-primary w-full justify-center" type="submit">Daftar</button>
            <p class="mt-3 text-center text-sm text-white/70">Sudah punya akun? <a href="{{ route('login') }}" class="text-orange-200 underline-offset-4 hover:underline">Masuk di sini</a>.</p>
        </div>
    </form>
</div>
@endsection
