@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-semibold text-white">Resep yang Kamu Bookmark</h1>
<p class="text-sm text-white/70">Simak koleksi resep yang sudah kamu simpan.</p>
@include('recipes.partials.list', ['recipes' => $recipes])
@endsection
