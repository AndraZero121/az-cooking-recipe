@extends('layouts.app')

@section('content')
<section id="resep" class="space-y-6" data-motion="fade-up">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="badge badge-muted">Eksplor Koleksi</p>
            <h2 class="text-2xl font-semibold text-white">Telusuri Resep</h2>
            <p class="text-sm text-white/70">Filter berdasarkan nama, bahan utama, serta cari inspirasi baru.</p>
        </div>
        <a href="{{ route('recipes.create') }}" class="btn-primary text-sm">
            <i class="fa-solid fa-circle-plus"></i> Tambah Resep
        </a>
    </div>
    <form method="GET" action="{{ route('home') }}" class="space-y-4 rounded-3xl border border-white/10 bg-white/5 p-5 md:flex md:flex-wrap md:items-end md:gap-4">
        <div class="flex-1 min-w-[240px]">
            <label for="search" class="text-xs font-semibold uppercase text-white/70">Cari nama resep</label>
            <div class="mt-2 flex items-center rounded-2xl border border-white/10 bg-white/10 pr-3">
                <i class="fa-solid fa-magnifying-glass px-3 text-white/60"></i>
                <input id="search" type="text" name="q" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="w-full border-0 bg-transparent py-3 text-sm text-white placeholder:text-white/50 focus:outline-none" placeholder="Contoh: Rendang" value="{{ $search }}">
            </div>
        </div>
        <div class="flex-1 min-w-[240px]">
            <label for="ingredientSelect" class="text-xs font-semibold uppercase text-white/70">Filter bahan</label>
            <div class="mt-2 rounded-2xl border border-white/10 bg-white/10 max-h-44 overflow-y-auto px-3 py-2 space-y-2">
                @foreach($ingredients as $ingredient)
                    <label class="flex items-center gap-3 text-sm text-white/80">
                        <input type="checkbox" name="ingredient_ids[]" value="{{ $ingredient->id }}" class="h-4 w-4 rounded border-white/30 bg-white/10" @checked(in_array($ingredient->id, $selectedIngredients))>
                        {{ $ingredient->name }}
                    </label>
                @endforeach
            </div>
            <p class="mt-1 text-xs text-white/50">Centang bahan yang ingin kamu gunakan.</p>
        </div>
        <div class="flex items-end justify-end">
            <button type="submit" class="btn-outline">
                <i class="fa-solid fa-filter"></i> Terapkan Filter
            </button>
        </div>
    </form>

    <div class="space-y-4">
        @forelse($recipes as $recipe)
            <article class="rounded-3xl border border-white/10 bg-gradient-to-br from-white/20 to-white/5 text-white shadow-[var(--shadow-soft)]" data-motion="fade-up">
                <div class="overflow-hidden rounded-t-3xl">
                    <img src="{{ $recipe->cover_image_url }}" alt="Foto {{ $recipe->title }}" class="h-52 w-full object-cover">
                </div>
                <div class="space-y-4 p-4">
                    <div>
                        <h3 class="text-2xl font-semibold">{{ $recipe->title }}</h3>
                        <p class="text-sm text-white/70">{{ $recipe->summary ?? \Illuminate\Support\Str::limit(strip_tags($recipe->instructions), 180) }}</p>
                    </div>
                    <div class="flex flex-wrap gap-4 text-xs text-white/70">
                        <span><i class="fa-solid fa-layer-group text-orange-300"></i> {{ ucfirst($recipe->difficulty) }}</span>
                        <span>{{ $recipe->serving_size }} porsi</span>
                        <span><i class="fa-regular fa-clock text-orange-200"></i> {{ $recipe->prep_minutes + $recipe->cook_minutes }} menit</span>
                        <span><i class="fa-solid fa-star text-amber-300"></i> {{ number_format($recipe->average_rating, 1) }} ({{ $recipe->ratings_count }})</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <div class="flex items-center gap-2">
                            <img src="{{ $recipe->author->avatar_url }}" class="h-10 w-10 rounded-full border border-white/20 object-cover" alt="Avatar {{ $recipe->author->name }}">
                            <span class="text-white/80">{{ $recipe->author->name }}</span>
                        </div>
                        <a href="{{ route('recipes.show', $recipe) }}" class="btn-primary text-xs">
                            Detail
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <p class="rounded-2xl border border-dashed border-white/20 p-4 text-center text-white/70">Belum ada resep untuk filter ini.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $recipes->links() }}</div>
</section>

<section id="pencarian" class="mt-12 space-y-6" data-motion="fade-up">
    <div class="flex flex-col gap-3">
        <p class="badge badge-muted">Eksperimen Pantry</p>
        <h2 class="text-2xl font-semibold text-white">Cari Berdasarkan Bahan</h2>
        <p class="text-sm text-white/70">Masukkan stok bahan untuk menemukan resep yang bisa langsung dimasak.</p>
    </div>
    <form method="GET" action="{{ route('home') }}" class="space-y-4 rounded-3xl border border-white/10 bg-white/5 p-5">
        <input type="hidden" name="q" value="{{ $search }}">
        @for($i = 0; $i < max(1, count($availableIngredients)); $i++)
            @php($row = $availableIngredients[$i] ?? ['ingredient_id' => '', 'quantity' => ''])
            <div class="grid gap-4 md:grid-cols-[2fr,1fr]">
                <div>
                    <label class="text-xs font-semibold uppercase text-white/70">Bahan {{ $i + 1 }}</label>
                    <select name="available_ingredients[{{ $i }}][ingredient_id]" class="input mt-2">
                        <option value="">Pilih bahan</option>
                        @foreach($ingredients as $ingredient)
                            <option value="{{ $ingredient->id }}" @selected($row['ingredient_id'] == $ingredient->id)>{{ $ingredient->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase text-white/70">Jumlah</label>
                    <input type="number" step="0.1" min="0" name="available_ingredients[{{ $i }}][quantity]" class="input mt-2" value="{{ $row['quantity'] }}" placeholder="Misal 1.5">
                </div>
            </div>
        @endfor
        <button type="submit" class="btn-outline">
            <i class="fa-solid fa-wand-magic-sparkles"></i> Cari Resep Cocok
        </button>
    </form>
    @if($makeableRecipes->isNotEmpty())
        <div class="rounded-3xl border border-emerald-300/20 bg-emerald-400/10 p-4 text-sm text-emerald-100">
            <h3 class="text-lg font-semibold text-white">Resep yang bisa langsung dimasak</h3>
            <ul class="mt-2 space-y-2">
                @foreach($makeableRecipes as $recipe)
                    <li>
                        <a href="{{ route('recipes.show', $recipe) }}" class="text-white hover:underline">{{ $recipe->title }}</a>
                        <span class="text-white/60">• membutuhkan {{ $recipe->recipeIngredients->count() }} bahan</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @elseif(request()->has('available_ingredients'))
        <p class="rounded-2xl border border-dashed border-red-400/30 bg-red-400/10 p-4 text-sm text-red-100">Belum ada resep yang memenuhi kombinasi bahan ini.</p>
    @endif
</section>

<section id="membership" class="mt-12 grid gap-6 md:grid-cols-3" data-motion="fade-up">
    <div class="rounded-3xl bg-gradient-to-br from-sky-500/20 to-indigo-500/20 p-5 ring-1 ring-white/10">
        <h3 class="text-xl font-semibold text-white"><i class="fa-solid fa-crown mr-2 text-amber-300"></i>Membership</h3>
        <p class="mt-2 text-sm text-white/80">Daftar gratis untuk like, bookmark, hingga menulis resep unggulan.</p>
        <ul class="mt-4 space-y-2 text-sm text-white/70">
            <li><i class="fa-solid fa-check mr-2 text-emerald-300"></i>Tambah resep via website</li>
            <li><i class="fa-solid fa-check mr-2 text-emerald-300"></i>Kelola komentar resep sendiri</li>
            <li><i class="fa-solid fa-check mr-2 text-emerald-300"></i>Bookmark resep favorit</li>
        </ul>
    </div>
    <div class="rounded-3xl bg-gradient-to-br from-amber-500/20 to-orange-500/20 p-5 ring-1 ring-white/10">
        <h3 class="text-xl font-semibold text-white"><i class="fa-solid fa-comments mr-2"></i>Komentar Tamu</h3>
        <p class="mt-2 text-sm text-white/80">Pengunjung tanpa login dapat berdiskusi cukup dengan nama & email ala Disqus.</p>
    </div>
    <div class="rounded-3xl bg-gradient-to-br from-rose-500/20 to-fuchsia-500/20 p-5 ring-1 ring-white/10">
        <h3 class="text-xl font-semibold text-white"><i class="fa-solid fa-heart mr-2"></i>Fitur Sosial</h3>
        <p class="mt-2 text-sm text-white/80">Like, bookmark & komentar terhubung agar komunitas bisa saling memberi masukan.</p>
    </div>
</section>
@endsection
