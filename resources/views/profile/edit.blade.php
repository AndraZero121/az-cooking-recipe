@extends('layouts.app')

@section('content')
<div class="space-y-4" data-motion="fade-up">
    <div>
        <p class="badge badge-muted">Pengaturan Akun</p>
        <h1 class="text-3xl font-semibold text-white">Profil Saya</h1>
        <p class="text-sm text-white/70">Perbarui identitas, email, bio, dan foto profil Anda.</p>
    </div>

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5 rounded-3xl border border-white/10 bg-white/5 p-6">
        @csrf
        @method('PUT')
        <div class="flex flex-col gap-4 md:flex-row md:items-center">
            <img src="{{ $user->avatar_url }}" class="h-20 w-20 rounded-full border border-white/20 object-cover" alt="Avatar">
            <div class="flex-1">
                <label class="text-xs font-semibold uppercase text-white/70">Foto profil</label>
                <input type="file" name="avatar" class="input mt-2" accept="image/*">
                <label class="mt-2 flex items-center gap-2 text-sm text-white/70">
                    <input type="checkbox" name="remove_avatar" value="1" class="h-4 w-4 rounded border-white/30 bg-white/10"> Hapus foto saat ini
                </label>
            </div>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="text-xs font-semibold uppercase text-white/70">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="input mt-2" required>
            </div>
            <div>
                <label class="text-xs font-semibold uppercase text-white/70">Username</label>
                <input type="text" name="username" value="{{ old('username', $user->username) }}" class="input mt-2">
            </div>
            <div>
                <label class="text-xs font-semibold uppercase text-white/70">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="input mt-2" required>
            </div>
            <div>
                <label class="text-xs font-semibold uppercase text-white/70">Bio</label>
                <textarea name="bio" rows="3" class="input mt-2 h-32" placeholder="Ceritakan sedikit tentang diri Anda">{{ old('bio', $user->bio) }}</textarea>
            </div>
        </div>
        <button type="submit" class="btn-primary text-sm">Simpan Perubahan</button>
    </form>
</div>
@endsection
