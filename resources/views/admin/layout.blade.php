<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin — PEKA')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/peka-mark.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-900 antialiased">
<div class="min-h-screen lg:flex">
    <!-- Sidebar -->
    <aside class="w-full lg:w-68 shrink-0 bg-[#071330] text-slate-300 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between px-6 py-5 border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/peka-logo.png') }}" alt="PEKA" class="h-9 w-auto object-contain">
                    <div>
                        <span class="block font-display text-sm font-bold text-white">Admin PEKA</span>
                        <span class="block text-[10px] font-semibold text-amber-300">Content &amp; Movement Hub</span>
                    </div>
                </a>
            </div>

            <nav class="p-4 space-y-1 text-sm font-semibold">
                @php
                    $navItems = [
                        ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'label' => 'Dashboard'],
                        ['route' => 'admin.posts.index', 'pattern' => 'admin.posts.*', 'label' => 'Portal Berita'],
                        ['route' => 'admin.programs.index', 'pattern' => 'admin.programs.*', 'label' => 'Program Gerakan'],
                        ['route' => 'admin.profiles.index', 'pattern' => 'admin.profiles.*', 'label' => 'Profil & Konten Partai'],
                        ['route' => 'admin.aspirations.index', 'pattern' => 'admin.aspirations.*', 'label' => 'Ruang PEKA (Aspirasi)'],
                        ['route' => 'admin.partners.index', 'pattern' => 'admin.partners.*', 'label' => 'Mitra UMKM'],
                        ['route' => 'admin.events.index', 'pattern' => 'admin.events.*', 'label' => 'Agenda Kegiatan'],
                    ];
                @endphp

                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}" class="flex items-center justify-between rounded-xl px-4 py-2.5 transition {{ request()->routeIs($item['pattern']) ? 'bg-blue-600 text-white shadow-md shadow-blue-600/20' : 'hover:bg-white/10 hover:text-white' }}">
                        <span>{{ $item['label'] }}</span>
                        @if(request()->routeIs($item['pattern']))
                            <span class="h-2 w-2 rounded-full bg-amber-300"></span>
                        @endif
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="p-4 border-t border-white/10 space-y-2.5">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-center gap-1.5 rounded-xl border border-white/15 bg-white/5 px-4 py-2.5 text-xs font-bold text-sky-300 hover:bg-white/10 transition">
                Lihat Website Publik ↗
            </a>
            <div class="flex items-center justify-between px-2 pt-1 text-xs">
                <span class="truncate font-semibold text-white">{{ auth()->user()?->name }}</span>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="font-bold text-amber-300 hover:text-amber-200 cursor-pointer">Keluar</button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between">
            <h1 class="font-display text-xl font-bold text-[#071330]">@yield('page_title', 'Dashboard Admin')</h1>
            <span class="rounded-full bg-blue-50 border border-blue-200 px-3 py-1 text-xs font-bold text-blue-700">PEKA CMS • PHP {{ PHP_VERSION }}</span>
        </header>

        <main class="flex-1 p-6 space-y-6">
            @if(session('success'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-semibold text-emerald-900">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-3.5 text-sm text-rose-900">
                    <p class="font-bold">Terjadi kesalahan validasi:</p>
                    <ul class="mt-1 list-disc list-inside text-xs">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
