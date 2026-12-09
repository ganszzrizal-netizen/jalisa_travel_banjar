<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Petugas') — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 font-sans antialiased text-slate-800">
    <div class="min-h-screen md:flex">
        <aside class="w-full bg-emerald-900 text-emerald-50 md:min-h-screen md:w-64">
            <div class="border-b border-emerald-800 p-5">
                <a href="{{ route('petugas.dashboard') }}" class="text-xl font-bold">Rental Mobil</a>
                <p class="mt-1 text-xs uppercase tracking-widest text-emerald-300">Panel Petugas</p>
            </div>
            <nav class="space-y-1 p-3 text-sm">
                <a href="{{ route('petugas.dashboard') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('petugas.dashboard') ? 'bg-emerald-600 text-white' : 'hover:bg-emerald-800' }}">Dashboard</a>
                <a href="{{ route('petugas.penyewaan.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('petugas.penyewaan.*') ? 'bg-emerald-600 text-white' : 'hover:bg-emerald-800' }}">Penyewaan</a>
                <a href="{{ route('petugas.pengembalian.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('petugas.pengembalian.*') ? 'bg-emerald-600 text-white' : 'hover:bg-emerald-800' }}">Pengembalian</a>
                <a href="{{ route('petugas.pelanggan.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('petugas.pelanggan.*') ? 'bg-emerald-600 text-white' : 'hover:bg-emerald-800' }}">Pelanggan</a>
            </nav>
        </aside>

        <div class="flex-1">
            <header class="flex items-center justify-between bg-white px-4 py-4 shadow-sm md:px-6">
                <h1 class="text-lg font-semibold text-slate-800">@yield('title', 'Dashboard')</h1>
                <div class="flex items-center gap-3 text-sm">
                    <span class="hidden text-slate-500 sm:inline">{{ auth()->user()->name }}</span>
                    <a href="{{ route('profile.edit') }}" class="text-emerald-700 hover:underline">Profil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-rose-600 hover:underline">Logout</button>
                    </form>
                </div>
            </header>

            <main class="p-4 md:p-6">
                @include('partials.flash')
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
