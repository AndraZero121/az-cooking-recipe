<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'AZCook' }}</title>
    <meta name="theme-color" content="#0f172a">
    <link rel="preconnect" href="https://fonts.bunny.net">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
@php
    $flashMessage = session('status');
    $flashError = session('error') ?? session('danger');
@endphp
<body class="min-h-screen" data-flash="{{ $flashMessage }}" data-flash-error="{{ $flashError }}" data-errors='@json($errors->all())'>
    <div class="relative overflow-hidden">
        <header class="sticky top-0 z-40 border-b border-white/10 bg-slate-900/80 backdrop-blur-xl">
            <div class="mx-auto flex w-full max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
                <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-bold text-white">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-orange-400 to-pink-500 text-slate-950">
                        <i class="fa-solid fa-fire-burner"></i>
                    </span>
                    AZCook
                </a>
                <nav class="hidden items-center gap-6 text-sm font-semibold text-slate-200 md:flex">
                    <a href="{{ route('home') }}#hero" class="hover:text-white">Beranda</a>
                    <a href="{{ route('home') }}#resep" class="hover:text-white">Resep</a>
                    <a href="{{ route('home') }}#pencarian" class="hover:text-white">Pencarian Bahan</a>
                    <a href="{{ route('home') }}#membership" class="hover:text-white">Membership</a>
                </nav>
                <button class="text-white md:hidden" id="mobileMenuToggle" aria-label="Toggle menu">
                    <i class="fa-solid fa-bars text-2xl"></i>
                </button>
                <div class="hidden items-center gap-3 md:flex">
                    @auth
                        <div class="relative">
                            <button id="profileMenuToggle" class="flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1">
                                <img src="{{ auth()->user()->avatar_url }}" alt="Avatar" class="h-8 w-8 rounded-full border border-white/20 object-cover">
                                <span class="text-sm text-slate-100">{{ auth()->user()->name }}</span>
                                <i class="fa-solid fa-chevron-down text-xs text-white/70"></i>
                            </button>
                            <div id="profileMenu" class="absolute right-0 z-50 mt-3 hidden w-48 rounded-2xl border border-white/10 bg-slate-900/95 p-3 text-sm text-white shadow-xl">
                                <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3 py-2 hover:bg-white/10">Lihat Profil</a>
                                <a href="{{ route('recipes.liked') }}" class="block rounded-xl px-3 py-2 hover:bg-white/10">Resep Disukai</a>
                                <a href="{{ route('recipes.bookmarked') }}" class="block rounded-xl px-3 py-2 hover:bg-white/10">Bookmark Saya</a>
                                <a href="{{ route('recipes.create') }}" class="block rounded-xl px-3 py-2 hover:bg-white/10">Tambah Resep</a>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.recipes.index') }}" class="block rounded-xl px-3 py-2 hover:bg-white/10">Panel Admin</a>
                                @endif
                                <form action="{{ route('logout') }}" method="POST" class="mt-2">
                                    @csrf
                                    <button type="submit" class="w-full rounded-xl px-3 py-2 text-left hover:bg-white/10">Logout</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn-outline text-sm">
                            <i class="fa-solid fa-right-to-bracket"></i> Login
                        </a>
                        <a href="{{ route('register') }}" class="btn-primary text-sm">
                            <i class="fa-solid fa-user-plus"></i> Daftar
                        </a>
                    @endauth
                </div>
            </div>
            <div class="hidden md:hidden" id="mobileMenu">
                <div class="border-t border-white/10 bg-slate-900/90 px-4 py-4 text-sm text-white space-y-3">
                    <div class="rounded-xl border border-white/15 bg-white/5 p-3 text-white/80 space-y-2">
                        <p class="font-semibold">Menu</p>
                        <a href="{{ route('home') }}#hero" class="block">Beranda</a>
                        <a href="{{ route('home') }}#resep" class="block">Resep</a>
                        <a href="{{ route('home') }}#pencarian" class="block">Pencarian Bahan</a>
                        <a href="{{ route('home') }}#membership" class="block">Membership</a>
                    </div>
                    <div class="border-t border-white/10 pt-3 space-y-2">
                        @auth
                            <a href="{{ route('profile.edit') }}" class="btn-outline w-full justify-center text-xs">Profil</a>
                            <a href="{{ route('recipes.liked') }}" class="btn-outline w-full justify-center text-xs">Resep Disukai</a>
                            <a href="{{ route('recipes.bookmarked') }}" class="btn-outline w-full justify-center text-xs">Bookmark Saya</a>
                            <a href="{{ route('recipes.create') }}" class="btn-primary w-full justify-center text-xs">Resep Baru</a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-outline w-full justify-center text-xs">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn-outline w-full justify-center text-xs">Login</a>
                            <a href="{{ route('register') }}" class="btn-primary w-full justify-center text-xs">Daftar</a>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        <main id="hero" class="mx-auto w-full max-w-5xl px-4 py-8 sm:px-6 md:py-12 lg:py-16">
            <div class="space-y-8">
                @if(auth()->check() && auth()->user()->isAdmin() && request()->is('admin*'))
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-4 flex flex-wrap items-center gap-3 text-sm text-white">
                        <span class="text-xs uppercase tracking-[0.4em] text-white/70">Admin Shortcut</span>
                        <a href="{{ route('admin.recipes.index') }}" class="btn-outline text-xs">Approval Resep</a>
                        <a href="{{ route('admin.ingredients.index') }}" class="btn-outline text-xs">Bahan</a>
                        <a href="{{ route('admin.members.index') }}" class="btn-outline text-xs">Members</a>
                    </div>
                @endif
                <div class="glass-panel relative overflow-hidden px-6 py-8 md:px-10" data-motion="fade">
                    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-[0.4em] text-white/70">AZCook Platform</p>
                            <h1 class="mt-3 text-3xl font-bold text-white md:text-4xl">
                                Jelajahi resep favorit & bagikan kreasi terbaikmu
                            </h1>
                            <p class="mt-3 max-w-2xl text-base text-slate-200">
                                UI baru ini memanfaatkan TailwindCSS, FontAwesome, Lenis scroll, Framer Motion animation, dan Sonner toast untuk pengalaman modern.
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('recipes.create') }}" class="btn-primary">
                                <i class="fa-solid fa-bowl-food"></i> Upload Resep
                            </a>
                            <a href="{{ route('home') }}#resep" class="btn-outline">
                                <i class="fa-solid fa-list"></i> Lihat Koleksi
                            </a>
                        </div>
                    </div>
                    <div class="grid gap-4 md:grid-cols-3">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <p class="text-sm text-white/70">Resep Tayang</p>
                            <p class="text-3xl font-semibold text-white">{{ \App\Models\Recipe::approved()->count() }}</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <p class="text-sm text-white/70">Bahan Tersedia</p>
                            <p class="text-3xl font-semibold text-white">{{ \App\Models\Ingredient::count() }}</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <p class="text-sm text-white/70">Member Aktif</p>
                            <p class="text-3xl font-semibold text-white">{{ \App\Models\User::members()->where('status', 'active')->count() }}</p>
                        </div>
                    </div>
                    <div class="pointer-events-none absolute inset-0 -z-10 animate-pulse bg-gradient-to-r from-orange-400/20 via-transparent to-pink-500/20"></div>
                </div>

                <div class="glass-panel px-4 py-6 md:px-6">
                    <div class="space-y-6">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.5em] text-white/60">Panel</p>
                            <h2 class="text-2xl font-semibold text-white">Area Konten</h2>
                        </div>
                        <div class="flex flex-col gap-6 lg:flex-row">
                            <aside class="space-y-4 lg:w-64">
                                <div class="rounded-2xl border border-white/5 bg-white/5 p-4">
                                    <p class="text-sm text-white/70">Navigasi Cepat</p>
                                    <ul class="mt-3 space-y-2 text-sm text-white/80">
                                        <li><a href="{{ route('home') }}#resep" class="hover:text-white"><i class="fa-solid fa-utensils mr-2 text-orange-300"></i>Daftar Resep</a></li>
                                        <li><a href="{{ route('home') }}#pencarian" class="hover:text-white"><i class="fa-solid fa-magnifying-glass mr-2 text-sky-300"></i>Filter Bahan</a></li>
                                        <li><a href="{{ route('home') }}#membership" class="hover:text-white"><i class="fa-solid fa-star mr-2 text-amber-300"></i>Keanggotaan</a></li>
                                    </ul>
                                </div>
                                @auth
                                    <div class="rounded-2xl border border-white/5 bg-white/5 p-4 text-sm text-white/80">
                                        <p class="font-semibold text-white">Akun Cepat</p>
                                        <div class="mt-2 flex flex-col gap-2">
                                            <a href="{{ route('recipes.mine') }}" class="hover:text-white"><i class="fa-solid fa-heart mr-2 text-rose-300"></i>Resep Saya</a>
                                            <form action="{{ route('logout') }}" method="POST">
                                                @csrf
                                                <button type="submit" class="hover:text-white"><i class="fa-solid fa-right-from-bracket mr-2 text-slate-300"></i>Logout</button>
                                            </form>
                                        </div>
                                    </div>
                                @endauth
                            </aside>
                            <section class="w-full rounded-3xl border border-white/10 bg-white/5 p-6">
                                @yield('content')
                            </section>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="border-t border-white/5 bg-slate-950/80 px-4 py-6 text-sm text-white/70 backdrop-blur-xl">
            <div class="mx-auto flex w-full max-w-6xl flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="font-semibold text-white">AZCook</p>
                    <p class="text-xs text-white/60">Platform resep kolaboratif komunitas.</p>
                </div>
                <div class="flex flex-wrap gap-4 text-xs text-white/70">
                    <a href="{{ route('home') }}#resep" class="hover:text-white">Resep</a>
                    <a href="{{ route('home') }}#pencarian" class="hover:text-white">Cari Bahan</a>
                    <a href="{{ route('home') }}#membership" class="hover:text-white">Membership</a>
                    <a href="{{ route('profile.edit') }}" class="hover:text-white">Profil</a>
                </div>
                <p class="text-xs text-white/60 text-center md:text-right">© {{ date('Y') }} AZCook • Laravel 12 • TailwindCSS + Vite</p>
            </div>
        </footer>
    </div>

    <div id="sonner-root"></div>
    @stack('scripts')
</body>
</html>
