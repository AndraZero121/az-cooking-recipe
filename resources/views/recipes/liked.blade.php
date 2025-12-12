@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-semibold text-white">Resep yang Kamu Sukai</h1>
<p class="text-sm text-white/70">Daftar semua resep yang pernah kamu beri like.</p>
@include('recipes.partials.list', ['recipes' => $recipes])
@endsection
