@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-xl space-y-4 text-white">
    <div>
        <p class="badge badge-muted">Welcome Back</p>
        <h1 class="text-3xl font-semibold">Masuk ke AZCook</h1>
        <p class="text-sm text-white/70">Nikmati bookmark, like, serta unggah resep terbaikmu.</p>
    </div>
    <form action="{{ route('login') }}" method="POST" class="space-y-4 rounded-3xl border border-white/10 bg-white/5 p-6 shadow-[var(--shadow-soft)]">
        @csrf
        <div>
            <label for="email" class="text-xs font-semibold uppercase text-white/70">Email</label>
            <input id="email" type="email" name="email" class="input mt-2" value="{{ old('email') }}" required autofocus>
        </div>
        <div>
            <label for="password" class="text-xs font-semibold uppercase text-white/70">Password</label>
            <input id="password" type="password" name="password" class="input mt-2" required>
        </div>
        <label class="flex items-center gap-2 text-sm text-white/80">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-white/30 bg-white/10">
            Ingat saya
        </label>
        <button class="btn-primary w-full justify-center" type="submit">Masuk</button>
        <p class="text-center text-sm text-white/70">Belum punya akun? <a href="{{ route('register') }}" class="text-orange-200 underline-offset-4 hover:underline">Daftar sekarang</a>.</p>
    </form>
</div>
@endsection
