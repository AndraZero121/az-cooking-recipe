@if($recipes->isEmpty())
    <p class="rounded-2xl border border-dashed border-white/20 p-4 text-center text-white/70">Belum ada resep pada daftar ini.</p>
@else
    <div class="space-y-4 mt-4">
        @foreach($recipes as $recipe)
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
        @endforeach
    </div>
    <div class="mt-6">{{ $recipes->links() }}</div>
@endif
