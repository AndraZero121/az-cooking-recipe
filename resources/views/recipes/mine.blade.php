@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-semibold text-white">Resep Saya</h1>
<p class="text-sm text-white/70">Koleksi resep yang kamu buat beserta status approval dan interaksi pembaca.</p>
<div class="mt-6 overflow-hidden rounded-3xl border border-white/10 bg-white/5">
    <table class="min-w-full divide-y divide-white/10 text-sm text-white">
        <thead class="bg-white/5 text-xs uppercase tracking-wider text-white/60">
            <tr>
                <th class="px-4 py-3 text-left">Judul</th>
                <th class="px-4 py-3 text-left">Status</th>
            <th class="px-4 py-3 text-left">Interaksi</th>
            <th class="px-4 py-3 text-left">Rating</th>
                <th class="px-4 py-3 text-left">Dibuat</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($recipes as $recipe)
                <tr class="hover:bg-white/5">
                    <td class="px-4 py-3">
                        <a href="{{ route('recipes.show', $recipe) }}" class="font-semibold text-white hover:underline">{{ $recipe->title }}</a>
                    </td>
                    <td class="px-4 py-3">
                        <span class="badge {{ $recipe->status === 'approved' ? 'bg-emerald-500/20 text-emerald-200' : ($recipe->status === 'pending' ? 'bg-amber-500/20 text-amber-100' : 'bg-rose-500/20 text-rose-100') }}">{{ strtoupper($recipe->status) }}</span>
                    </td>
                    <td class="px-4 py-3 text-white/80">
                        {{ $recipe->likes_count }} like • {{ $recipe->bookmarks_count }} bookmark • {{ $recipe->comments_count }} komentar
                    </td>
                    <td class="px-4 py-3 text-white/80">
                        {{ number_format($recipe->average_rating, 1) }} ({{ $recipe->ratings_count }} rating)
                    </td>
                    <td class="px-4 py-3 text-white/60">{{ $recipe->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-6 text-center text-white/60">Belum ada resep, yuk buat pertama!</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $recipes->links() }}
</div>
@endsection
