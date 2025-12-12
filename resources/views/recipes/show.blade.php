@extends('layouts.app')

@section('content')
<article class="space-y-6 rounded-3xl border border-white/15 bg-white/10 text-white shadow-[var(--shadow-soft)]">
    <div class="grid gap-6 p-6 lg:grid-cols-[1.6fr,1fr]">
        <div class="space-y-4">
            <div class="overflow-hidden rounded-3xl border border-white/15">
                <img src="{{ $recipe->cover_image_url }}" alt="Foto {{ $recipe->title }}" class="h-72 w-full object-cover">
            </div>
            <div class="flex flex-wrap items-center gap-4 rounded-3xl border border-white/10 bg-white/10 p-4">
                <img src="{{ $recipe->author->avatar_url }}" class="h-14 w-14 rounded-full border border-white/30 object-cover" alt="{{ $recipe->author->name }}">
                <div>
                    <p class="text-xs uppercase tracking-[0.4em] text-white/70">Ditulis oleh</p>
                    <p class="text-lg font-semibold">{{ $recipe->author->name }}</p>
                </div>
                <span class="stat-pill">{{ strtoupper($recipe->difficulty) }}</span>
            </div>
        </div>
        <div class="space-y-4 rounded-3xl border border-white/10 bg-slate-900/40 p-4">
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl font-semibold leading-tight">{{ $recipe->title }}</h1>
                <p class="text-sm text-white/70">{{ $recipe->serving_size }} porsi • total {{ $recipe->prep_minutes + $recipe->cook_minutes }} menit</p>
            </div>
            <div class="flex flex-wrap gap-3 text-xs text-white/75">
                <span class="stat-pill">Status {{ strtoupper($recipe->status) }}</span>
                <span class="stat-pill"><i class="fa-solid fa-heart text-rose-300"></i> {{ $recipe->likes_count }} suka</span>
                <span class="stat-pill"><i class="fa-solid fa-bookmark text-sky-300"></i> {{ $recipe->bookmarks_count }} bookmark</span>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/10 p-4 text-sm">
                <div class="flex items-center gap-2">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fa-solid fa-star {{ $i <= round($recipe->average_rating) ? 'text-amber-300' : 'text-white/25' }}"></i>
                    @endfor
                    <span>{{ number_format($recipe->average_rating, 1) }} / 5 • {{ $recipe->ratings_count }} rating</span>
                </div>
                @auth
                    <div class="mt-3 flex flex-wrap gap-3">
                        <form action="{{ route('recipes.like', $recipe) }}" method="POST">
                            @csrf
                            <button class="btn-outline text-xs" type="submit">{{ $hasLiked ? 'Batalkan Like' : 'Like' }}</button>
                        </form>
                        <form action="{{ route('recipes.bookmark', $recipe) }}" method="POST">
                            @csrf
                            <button class="btn-primary text-xs" type="submit">{{ $hasBookmarked ? 'Hapus Bookmark' : 'Bookmark' }}</button>
                        </form>
                    </div>
                @else
                    <p class="mt-3 text-xs text-white/70">Login untuk like & bookmark.</p>
                @endauth
            </div>
            @if($recipe->summary)
                <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                    <h3 class="text-lg font-semibold">Ringkasan</h3>
                    <p class="mt-2 text-white/80">{{ $recipe->summary }}</p>
                </div>
            @endif
        </div>
    </div>

    <div class="grid gap-6 px-6 pb-6 lg:grid-cols-2">
        <section class="section-card">
            <h3 class="text-xl font-semibold">Bahan</h3>
            <ul class="mt-4 space-y-2 text-sm text-white/85">
                @foreach($recipe->recipeIngredients as $item)
                    <li class="flex gap-2">
                        <span class="text-white/40"><i class="fa-solid fa-circle text-[6px]"></i></span>
                        <span>{{ $item->quantity }} {{ $item->unit }} {{ $item->ingredient->name }}
                            @if($item->preparation) <em class="text-white/60">- {{ $item->preparation }}</em> @endif
                            @if($item->notes) <small class="text-white/60">({{ $item->notes }})</small> @endif
                        </span>
                    </li>
                @endforeach
            </ul>
        </section>
        <section class="section-card">
            <h3 class="text-xl font-semibold">Instruksi</h3>
            <p class="mt-4 text-sm text-white/85">{!! nl2br(e($recipe->instructions)) !!}</p>
        </section>
    </div>

    @if(!empty($recipe->steps))
        <section class="mx-6 mb-6 rounded-3xl border border-white/10 bg-white/10 p-6">
            <h3 class="text-xl font-semibold text-white">Langkah-langkah</h3>
            <ol class="mt-4 space-y-3 text-sm text-white/85">
                @foreach($recipe->steps as $index => $step)
                    <li class="rounded-2xl border border-white/10 bg-white/10 p-3">
                        <span class="font-semibold text-white">Langkah {{ $index + 1 }}:</span> {{ $step }}
                    </li>
                @endforeach
            </ol>
        </section>
    @endif
</article>

<section class="mt-8 rounded-3xl border border-white/10 bg-white/10 p-6 text-white">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h2 class="text-2xl font-semibold">Komentar</h2>
        @auth
            <form action="{{ route('recipes.rate', $recipe) }}" method="POST" class="flex items-center gap-2 text-sm">
                @csrf
                <label for="rating" class="text-white/70">Beri rating:</label>
                <select name="rating" id="rating" class="input w-24 text-slate-900">
                    @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" @selected($userRating === $i)>{{ $i }}</option>
                    @endfor
                </select>
                <button type="submit" class="btn-primary text-xs">Simpan</button>
            </form>
        @else
            <p class="text-sm text-white/60">Login untuk memberikan rating.</p>
        @endauth
    </div>

    <div class="mt-4 space-y-4">
        @forelse($recipe->comments as $comment)
            <div class="rounded-2xl border border-white/10 bg-white/10 p-4 shadow-[var(--shadow-soft)]">
                <div class="flex items-center justify-between text-sm text-white/70">
                    <strong class="text-white">{{ $comment->author_name }}</strong>
                    <small>{{ $comment->created_at->diffForHumans() }}</small>
                </div>
                <p class="mt-2 text-sm text-white/80">{{ $comment->body }}</p>
                @auth
                    @if(auth()->user()->id === $recipe->user_id || auth()->user()->isAdmin())
                        <form action="{{ route('recipes.comments.destroy', [$recipe, $comment]) }}" method="POST" class="mt-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-outline text-xs text-red-200 hover:text-red-100">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </button>
                        </form>
                    @endif
                @endauth
            </div>
        @empty
            <p class="rounded-xl border border-dashed border-white/20 p-4 text-sm text-white/70">Belum ada komentar.</p>
        @endforelse
    </div>

    <div class="mt-6 rounded-2xl border border-white/10 bg-white/10 p-4">
        <h3 class="text-lg font-semibold">Tinggalkan Komentar</h3>
        <form action="{{ route('recipes.comments.store', $recipe) }}" method="POST" class="mt-4 space-y-4">
            @csrf
            @guest
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label for="author_name" class="text-xs font-semibold uppercase text-white/70">Nama</label>
                        <input type="text" name="author_name" id="author_name" class="input mt-2" value="{{ old('author_name') }}" required>
                    </div>
                    <div>
                        <label for="author_email" class="text-xs font-semibold uppercase text-white/70">Email</label>
                        <input type="email" name="author_email" id="author_email" class="input mt-2" value="{{ old('author_email') }}" required>
                    </div>
                </div>
            @else
                <p class="text-sm text-white/70">Kamu login sebagai {{ auth()->user()->name }}.</p>
            @endguest
            <div>
                <label for="body" class="text-xs font-semibold uppercase text-white/70">Komentar</label>
                <textarea name="body" id="body" rows="4" class="input mt-2 h-32" required>{{ old('body') }}</textarea>
            </div>
            <button type="submit" class="btn-primary text-sm">
                <i class="fa-solid fa-paper-plane"></i> Kirim Komentar
            </button>
        </form>
    </div>
</section>
@endsection
