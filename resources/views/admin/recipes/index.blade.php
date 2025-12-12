@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-semibold text-white">Approval Resep</h1>
<p class="text-sm text-white/70">Admin dapat meninjau semua resep yang dikirim member sebelum tayang.</p>
<form method="GET" class="mt-4 flex flex-wrap items-end gap-4">
    <div>
        <label for="status" class="text-xs font-semibold uppercase text-white/70">Status</label>
        <select name="status" id="status" class="input mt-2">
            @foreach(['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'] as $value => $label)
                <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <button class="btn-outline" type="submit">Filter</button>
    <span class="text-sm text-white/60">Total: {{ $recipes->total() }} resep</span>
</form>
<div class="mt-6 overflow-hidden rounded-3xl border border-white/10 bg-white/5">
    <table class="min-w-full divide-y divide-white/10 text-sm text-white">
        <thead class="bg-white/5 text-xs uppercase tracking-wider text-white/60">
            <tr>
                <th class="px-4 py-3 text-left">Judul</th>
                <th class="px-4 py-3 text-left">Pembuat</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3 text-left">Dikirim</th>
                <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/10">
            @foreach($recipes as $recipe)
                <tr>
                    <td class="px-4 py-3">{{ $recipe->title }}</td>
                    <td class="px-4 py-3 text-white/80">{{ $recipe->author->name }}</td>
                    <td class="px-4 py-3">{{ strtoupper($recipe->status) }}</td>
                    <td class="px-4 py-3 text-white/60">{{ $recipe->created_at->format('d M Y H:i') }}</td>
                    <td class="flex flex-wrap gap-2 px-4 py-3">
                        <a href="{{ route('recipes.show', $recipe) }}" class="btn-outline text-xs">Detail</a>
                        @if($recipe->status !== 'approved')
                            <form action="{{ route('admin.recipes.approve', $recipe) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="btn-primary text-xs">Approve</button>
                            </form>
                        @endif
                        @if($recipe->status !== 'rejected')
                            <form action="{{ route('admin.recipes.reject', $recipe) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="btn-outline text-xs text-red-200">Reject</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $recipes->links() }}</div>
@endsection
