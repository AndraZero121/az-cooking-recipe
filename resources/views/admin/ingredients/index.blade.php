@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-semibold text-white">Master Data Bahan Makanan</h1>
<p class="text-sm text-white/70">Kelola daftar bahan yang bisa digunakan oleh semua resep.</p>
<div class="mt-6 grid gap-6 lg:grid-cols-[1fr,2fr]">
    <section class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-[var(--shadow-soft)]">
        <h2 class="text-xl font-semibold text-white">Tambah Bahan Baru</h2>
        <form action="{{ route('admin.ingredients.store') }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <div>
                <label for="name" class="text-xs font-semibold uppercase text-white/70">Nama Bahan</label>
                <input type="text" id="name" name="name" class="input mt-2" required>
            </div>
            <div>
                <label for="description" class="text-xs font-semibold uppercase text-white/70">Deskripsi</label>
                <textarea id="description" name="description" rows="3" class="input mt-2"></textarea>
            </div>
            <div>
                <label for="default_unit" class="text-xs font-semibold uppercase text-white/70">Satuan default</label>
                <input id="default_unit" type="text" name="default_unit" class="input mt-2" placeholder="gr, kg, sdm" required>
            </div>
            <div>
                <label for="unit_hints" class="text-xs font-semibold uppercase text-white/70">Pilihan satuan lain</label>
                <input id="unit_hints" type="text" name="unit_hints" class="input mt-2" placeholder="gr,kg,potong">
            </div>
            <label class="flex items-center gap-2 text-sm text-white/80">
                <input type="checkbox" name="is_available" value="1" class="h-4 w-4 rounded border-white/40 bg-white/10" checked> Tersedia untuk dipilih
            </label>
            <button type="submit" class="btn-primary w-full justify-center">Simpan</button>
        </form>
    </section>
    <section class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-[var(--shadow-soft)]">
        <h2 class="text-xl font-semibold text-white">Daftar Bahan</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-white/10 text-sm text-white">
                <thead class="bg-white/5 text-xs uppercase tracking-wider text-white/60">
                    <tr>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Satuan</th>
                        <th class="px-4 py-3 text-left">Ketersediaan</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach($ingredients as $ingredient)
                        <tr>
                            <td class="px-4 py-3">{{ $ingredient->name }}</td>
                            <td class="px-4 py-3">{{ $ingredient->default_unit }}</td>
                            <td class="px-4 py-3">{{ $ingredient->is_available ? 'Aktif' : 'Nonaktif' }}</td>
                            <td class="px-4 py-3 space-y-2">
                                <details class="rounded-xl border border-white/15 bg-white/5 p-3">
                                    <summary class="cursor-pointer text-xs font-semibold uppercase text-white/70">Edit</summary>
                                    <form action="{{ route('admin.ingredients.update', $ingredient) }}" method="POST" class="mt-3 space-y-3">
                                        @csrf
                                        @method('PATCH')
                                        <label class="text-xs text-white/70">Nama
                                            <input type="text" name="name" value="{{ $ingredient->name }}" class="input mt-1" required>
                                        </label>
                                        <label class="text-xs text-white/70">Deskripsi
                                            <textarea name="description" rows="2" class="input mt-1">{{ $ingredient->description }}</textarea>
                                        </label>
                                        <label class="text-xs text-white/70">Satuan Default
                                            <input type="text" name="default_unit" value="{{ $ingredient->default_unit }}" class="input mt-1" required>
                                        </label>
                                        <label class="text-xs text-white/70">Pilihan Satuan
                                            <input type="text" name="unit_hints" value="{{ implode(',', $ingredient->unit_hints ?? []) }}" class="input mt-1">
                                        </label>
                                        <label class="flex items-center gap-2 text-xs text-white/70">
                                            <input type="checkbox" name="is_available" value="1" class="h-4 w-4 rounded border-white/40 bg-white/10" @checked($ingredient->is_available)> Aktif
                                        </label>
                                        <button class="btn-primary w-full justify-center text-xs" type="submit">Simpan Perubahan</button>
                                    </form>
                                </details>
                                <form action="{{ route('admin.ingredients.destroy', $ingredient) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-outline text-xs text-red-200 hover:text-red-100 w-full" onclick="return confirm('Hapus bahan?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $ingredients->links() }}</div>
    </section>
</div>
@endsection
