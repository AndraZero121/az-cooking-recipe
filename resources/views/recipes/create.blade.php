@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-semibold text-white">Tulis Resep Baru</h1>
<p class="text-sm text-white/70">Semua bahan harus dipilih dari master data. Resep member akan masuk proses approval admin.</p>
<form action="{{ route('recipes.store') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-8">
    @csrf
    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label for="title" class="text-xs font-semibold uppercase text-white/70">Judul Resep</label>
            <input type="text" id="title" name="title" class="input mt-2" value="{{ old('title') }}" required>
        </div>
        <div>
            <label for="summary" class="text-xs font-semibold uppercase text-white/70">Ringkasan Singkat</label>
            <textarea id="summary" name="summary" rows="2" class="input mt-2 h-24" placeholder="Ceritakan sedikit tentang resep ini">{{ old('summary') }}</textarea>
        </div>
        <div class="md:col-span-2">
            <label for="cover_image" class="text-xs font-semibold uppercase text-white/70">Foto Hidangan</label>
            <input type="file" id="cover_image" name="cover_image" class="input mt-2" accept="image/*">
            <p class="mt-1 text-xs text-white/60">Opsional, maksimal 4MB.</p>
        </div>
    </div>

    <div class="grid gap-5 md:grid-cols-4">
        <div>
            <label for="serving_size" class="text-xs font-semibold uppercase text-white/70">Jumlah Porsi</label>
            <input type="number" min="1" max="20" id="serving_size" name="serving_size" class="input mt-2" value="{{ old('serving_size', 4) }}">
        </div>
        <div>
            <label for="prep_minutes" class="text-xs font-semibold uppercase text-white/70">Waktu Persiapan (menit)</label>
            <input type="number" min="0" id="prep_minutes" name="prep_minutes" class="input mt-2" value="{{ old('prep_minutes', 10) }}">
        </div>
        <div>
            <label for="cook_minutes" class="text-xs font-semibold uppercase text-white/70">Waktu Memasak (menit)</label>
            <input type="number" min="0" id="cook_minutes" name="cook_minutes" class="input mt-2" value="{{ old('cook_minutes', 20) }}">
        </div>
        <div>
            <label for="difficulty" class="text-xs font-semibold uppercase text-white/70">Tingkat Kesulitan</label>
            <select id="difficulty" name="difficulty" class="input mt-2" required>
                @foreach(['easy' => 'Mudah', 'medium' => 'Menengah', 'hard' => 'Sulit'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('difficulty', 'easy') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div>
        <label for="instructions" class="text-xs font-semibold uppercase text-white/70">Deskripsi & Tips</label>
        <textarea id="instructions" name="instructions" rows="6" class="input mt-2 h-40" required>{{ old('instructions') }}</textarea>
    </div>

    <div>
        <label for="steps_text" class="text-xs font-semibold uppercase text-white/70">Langkah demi langkah</label>
        <textarea id="steps_text" name="steps_text" rows="6" class="input mt-2 h-40" placeholder="Pisahkan langkah dengan baris baru">{{ old('steps_text') }}</textarea>
    </div>

    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase text-white/70">Bahan Resep</p>
                <h2 class="text-xl font-semibold text-white">Gunakan master data</h2>
            </div>
            <button type="button" id="addIngredient" class="btn-outline text-xs uppercase">
                <i class="fa-solid fa-plus"></i> Tambah Bahan
            </button>
        </div>
        <div id="ingredientRows" class="flex flex-col gap-4">
            @php($oldIngredients = old('ingredients', [['ingredient_id' => '', 'quantity' => '', 'unit' => '', 'preparation' => '', 'notes' => '']]))
            @foreach($oldIngredients as $index => $ingredient)
                <div class="ingredient-row rounded-2xl border border-white/10 bg-white/5 p-4" data-index="{{ $index }}">
                    <div class="grid gap-4 md:grid-cols-3">
                        <div>
                            <label class="text-xs font-semibold uppercase text-white/70">Bahan</label>
                            <select name="ingredients[{{ $index }}][ingredient_id]" class="input mt-2" required>
                                <option value="">Pilih bahan</option>
                                @foreach($ingredients as $item)
                                    <option value="{{ $item->id }}" @selected($ingredient['ingredient_id'] == $item->id)>{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase text-white/70">Jumlah</label>
                            <input type="number" min="0" step="0.1" name="ingredients[{{ $index }}][quantity]" class="input mt-2" value="{{ $ingredient['quantity'] }}" required>
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase text-white/70">Satuan</label>
                            <input type="text" name="ingredients[{{ $index }}][unit]" class="input mt-2" value="{{ $ingredient['unit'] }}" placeholder="gr, kg, sdm" required>
                        </div>
                    </div>
                    <div class="mt-4 grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold uppercase text-white/70">Persiapan (opsional)</label>
                            <input type="text" name="ingredients[{{ $index }}][preparation]" class="input mt-2" value="{{ $ingredient['preparation'] }}" placeholder="cincang, iris">
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase text-white/70">Catatan</label>
                            <input type="text" name="ingredients[{{ $index }}][notes]" class="input mt-2" value="{{ $ingredient['notes'] }}" placeholder="opsional">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <button type="submit" class="btn-primary w-full justify-center text-base">Kirim Resep</button>
</form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const rows = document.getElementById('ingredientRows');
        const addButton = document.getElementById('addIngredient');
        let index = rows.children.length;

        addButton?.addEventListener('click', () => {
            const template = document.createElement('div');
            template.className = 'ingredient-row rounded-2xl border border-white/10 bg-white/5 p-4';
            template.dataset.index = index;
            template.innerHTML = `
                <div class="grid gap-4 md:grid-cols-3">
                    <div>
                        <label class="text-xs font-semibold uppercase text-white/70">Bahan</label>
                        <select name="ingredients[${index}][ingredient_id]" class="input mt-2" required>
                            <option value="">Pilih bahan</option>
                            @foreach($ingredients as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-white/70">Jumlah</label>
                        <input type="number" min="0" step="0.1" name="ingredients[${index}][quantity]" class="input mt-2" required>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-white/70">Satuan</label>
                        <input type="text" name="ingredients[${index}][unit]" class="input mt-2" placeholder="gr, kg, sdm" required>
                    </div>
                </div>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-xs font-semibold uppercase text-white/70">Persiapan (opsional)</label>
                        <input type="text" name="ingredients[${index}][preparation]" class="input mt-2" placeholder="cincang, iris">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-white/70">Catatan</label>
                        <input type="text" name="ingredients[${index}][notes]" class="input mt-2" placeholder="opsional">
                    </div>
                </div>
            `;
            rows.appendChild(template);
            index++;
        });
    });
</script>
@endpush
