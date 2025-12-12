@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-semibold text-white">Master Data Members</h1>
<p class="text-sm text-white/70">Admin bisa mensuspend atau mengaktifkan kembali member.</p>
<form method="GET" class="mt-4 flex flex-wrap items-end gap-4">
    <div>
        <label for="status" class="text-xs font-semibold uppercase text-white/70">Filter Status</label>
        <select name="status" id="status" class="input mt-2">
            <option value="">Semua</option>
            <option value="active" @selected($filterStatus === 'active')>Aktif</option>
            <option value="suspended" @selected($filterStatus === 'suspended')>Suspend</option>
        </select>
    </div>
    <button class="btn-outline" type="submit">Filter</button>
</form>
<div class="mt-6 overflow-hidden rounded-3xl border border-white/10 bg-white/5">
    <table class="min-w-full divide-y divide-white/10 text-sm text-white">
        <thead class="bg-white/5 text-xs uppercase tracking-wider text-white/60">
            <tr>
                <th class="px-4 py-3 text-left">Nama</th>
                <th class="px-4 py-3 text-left">Email</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3 text-left">Terdaftar</th>
                <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/10">
            @foreach($members as $member)
                <tr>
                    <td class="px-4 py-3">{{ $member->name }}</td>
                    <td class="px-4 py-3 text-white/80">{{ $member->email }}</td>
                    <td class="px-4 py-3">
                        <span class="badge {{ $member->status === 'active' ? 'bg-emerald-500/20 text-emerald-100' : 'bg-rose-500/20 text-rose-100' }}">{{ strtoupper($member->status) }}</span>
                    </td>
                    <td class="px-4 py-3 text-white/60">{{ $member->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3">
                        @if($member->status === 'active')
                            <form action="{{ route('admin.members.suspend', $member) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="btn-outline text-xs text-red-200">Suspend</button>
                            </form>
                        @else
                            <form action="{{ route('admin.members.activate', $member) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="btn-outline text-xs text-emerald-200">Aktifkan</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $members->links() }}</div>
@endsection
