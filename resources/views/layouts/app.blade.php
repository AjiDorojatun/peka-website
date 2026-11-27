<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PEKA — Partai Ekonomi Kerakyatan | Rakyat Berdaya, Ekonomi Berjaya')</title>
    <meta name="description" content="@yield('meta_description', 'PEKA (Partai Ekonomi Kerakyatan) — Rakyat Berdaya, Ekonomi Berjaya. Pusat pemberdayaan UMKM, pengusaha lokal, portal berita, dan Ruang Aspirasi PEKA.')">
    <link rel="icon" type="image/png" href="{{ asset('images/peka-mark.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 antialiased selection:bg-amber-300 selection:text-slate-950">

    <!-- Floating Modern Navbar -->
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/85 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <img src="{{ asset('images/peka-logo.png') }}" alt="Logo PEKA" class="h-10 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
                <div class="hidden sm:block leading-tight">
                    <span class="block text-sm font-extrabold tracking-tight text-[#071330]">Partai Ekonomi Kerakyatan</span>
                    <span class="block text-[11px] font-semibold text-blue-600">Rakyat Berdaya, Ekonomi Berjaya.</span>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-1 text-sm font-semibold text-slate-700">
                <a href="{{ route('home') }}#tentang" class="rounded-full px-3.5 py-2 transition hover:bg-blue-50 hover:text-blue-700">Tentang PEKA</a>
                <a href="{{ route('home') }}#visi-misi" class="rounded-full px-3.5 py-2 transition hover:bg-blue-50 hover:text-blue-700">Visi &amp; Misi</a>
                <a href="{{ route('home') }}#gerakan" class="rounded-full px-3.5 py-2 transition hover:bg-blue-50 hover:text-blue-700">Gerakan</a>
                <a href="{{ route('umkm.directory') }}" class="rounded-full px-3.5 py-2 transition {{ request()->routeIs('umkm.directory') ? 'bg-blue-50 text-blue-700' : 'hover:bg-blue-50 hover:text-blue-700' }}">Direktori UMKM</a>
                <a href="{{ route('news.index') }}" class="rounded-full px-3.5 py-2 transition {{ request()->routeIs('news.*') ? 'bg-blue-50 text-blue-700' : 'hover:bg-blue-50 hover:text-blue-700' }}">Berita</a>
                <a href="{{ route('ruang-peka') }}" class="rounded-full px-3.5 py-2 transition {{ request()->routeIs('ruang-peka') ? 'bg-amber-100 text-amber-900' : 'hover:bg-amber-50 hover:text-amber-700' }}">Ruang PEKA</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <button type="button" data-open-umkm-modal class="hidden sm:inline-flex items-center gap-1.5 rounded-full bg-amber-400 px-4 py-2 text-xs font-extrabold text-slate-950 shadow-sm shadow-amber-400/30 transition hover:-translate-y-0.5 hover:bg-amber-300 cursor-pointer">
                    <span>Gabung UMKM</span>
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </button>
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-slate-900 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-blue-700">
                    <span>{{ auth()->check() ? 'Dashboard' : 'Admin' }}</span>
                </a>
                <button type="button" id="mobile-menu-btn" aria-label="Buka navigasi" class="inline-flex lg:hidden items-center justify-center rounded-xl border border-slate-200 p-2 text-slate-700 hover:bg-slate-100">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden border-t border-slate-100 bg-white px-4 py-4 lg:hidden">
            <div class="flex flex-col gap-2 text-sm font-semibold text-slate-700">
                <a href="{{ route('home') }}#tentang" class="rounded-xl px-3 py-2 hover:bg-blue-50">Tentang PEKA</a>
                <a href="{{ route('home') }}#visi-misi" class="rounded-xl px-3 py-2 hover:bg-blue-50">Visi &amp; Misi</a>
                <a href="{{ route('home') }}#gerakan" class="rounded-xl px-3 py-2 hover:bg-blue-50">Gerakan PEKA</a>
                <a href="{{ route('umkm.directory') }}" class="rounded-xl px-3 py-2 hover:bg-blue-50">Direktori UMKM</a>
                <a href="{{ route('news.index') }}" class="rounded-xl px-3 py-2 hover:bg-blue-50">Portal Berita</a>
                <a href="{{ route('ruang-peka') }}" class="rounded-xl px-3 py-2 bg-amber-50 text-amber-900">Ruang PEKA</a>
                <button type="button" data-open-umkm-modal class="mt-2 rounded-xl bg-amber-400 px-4 py-2.5 text-center font-extrabold text-slate-950">Gabung Mitra UMKM</button>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#071330] text-slate-300 border-t border-white/10">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/peka-logo.png') }}" alt="Logo PEKA" class="h-12 w-auto object-contain">
                        <div>
                            <p class="font-display text-lg font-bold text-white">PEKA</p>
                            <p class="text-xs font-semibold text-amber-300">Partai Ekonomi Kerakyatan</p>
                        </div>
                    </div>
                    <p class="max-w-md text-sm leading-relaxed text-slate-300">
                        “Rakyat Berdaya, Ekonomi Berjaya.” Mendorong UMKM, pengusaha komersial, dan perintis usaha Indonesia naik kelas melalui digitalisasi dan kolaborasi ekonomi berkeadilan.
                    </p>
                    <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/30 bg-sky-400/10 px-4 py-1.5 text-xs font-bold text-sky-300">
                        <span>RUANG PEKA:</span>
                        <span class="text-amber-300">Dari Aspirasi, Menjadi Aksi.</span>
                    </div>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-amber-300 mb-4">Jelajah Kanal</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}#tentang" class="hover:text-white transition">Kenalan dengan PEKA</a></li>
                        <li><a href="{{ route('home') }}#gerakan" class="hover:text-white transition">4 Pilar Gerakan PEKA</a></li>
                        <li><a href="{{ route('umkm.directory') }}" class="hover:text-white transition">Direktori &amp; Agenda UMKM</a></li>
                        <li><a href="{{ route('news.index') }}" class="hover:text-white transition">Portal Berita &amp; Edukasi</a></li>
                        <li><a href="{{ route('ruang-peka') }}" class="hover:text-white transition">Ruang PEKA (Aspirasi)</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-amber-300 mb-4">Kontak &amp; Pengelola</h3>
                    <ul class="space-y-2.5 text-sm text-slate-300">
                        <li>
                            <a href="https://wa.me/6282322297840" target="_blank" rel="noopener" class="hover:text-white transition">
                                <span class="block font-semibold text-white">WhatsApp: +62 823-2229-7840</span>
                                <span class="block text-xs text-slate-400">Achmad Mumtaz</span>
                            </a>
                        </li>
                        <li>Surabaya, Indonesia</li>
                        <li class="pt-2">
                            <a href="{{ route('admin.login') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-white/10 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-600 transition">
                                Masuk Panel Admin →
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-white/10 pt-6 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} PEKA — Partai Ekonomi Kerakyatan. Ekonomi Kuat, Rakyat Berdaya!</p>
                <p>Dibangun untuk Ekosistem UMKM &amp; Perintis Usaha Indonesia</p>
            </div>
        </div>
    </footer>

    <!-- Modal Pendaftaran Mitra UMKM (Tersedia di seluruh halaman publik) -->
    @php
        $modalPrograms = \App\Models\Program::where('is_active', true)->orderBy('sort_order')->get();
    @endphp
    <div id="umkm-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm">
        <div class="relative w-full max-w-xl rounded-3xl bg-white p-6 sm:p-8 shadow-2xl border border-slate-100 max-h-[92vh] overflow-y-auto">
            <button type="button" data-close-umkm-modal class="absolute right-5 top-5 rounded-full bg-slate-100 p-2 text-slate-500 hover:bg-slate-200 hover:text-slate-900 cursor-pointer" aria-label="Tutup modal">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </button>

            <div class="mb-6">
                <span class="inline-block rounded-full bg-blue-100 px-3 py-1 text-xs font-extrabold text-blue-700">GABUNG GERAKAN PEKA</span>
                <h3 class="mt-2 font-display text-2xl font-bold text-[#071330]">Daftarkan Usahamu ke Ekosistem PEKA</h3>
                <p class="mt-1 text-sm text-slate-600">Terbuka untuk perintis usaha, pelaku UMKM, hingga pengusaha komersial lokal.</p>
            </div>

            <form action="{{ route('partners.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Usaha / Brand *</label>
                        <input type="text" name="business_name" required placeholder="cth: Kopi Nusantara" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Pemilik / Founder *</label>
                        <input type="text" name="owner_name" required placeholder="Nama lengkapmu" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Skala Usaha *</label>
                        <select name="business_scale" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
                            @foreach(\App\Models\UmkmPartner::SCALES as $scale)
                                <option value="{{ $scale }}">{{ $scale }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Sektor Bisnis *</label>
                        <select name="sector" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
                            @foreach(\App\Models\UmkmPartner::SECTORS as $sector)
                                <option value="{{ $sector }}">{{ $sector }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Program Minat Utama</label>
                        <select name="program_id" id="modal-program-id" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
                            <option value="">Semua Program PEKA</option>
                            @foreach($modalPrograms as $prog)
                                <option value="{{ $prog->id }}">{{ $prog->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kota / Kabupaten *</label>
                        <input type="text" name="city" required placeholder="cth: Bandung" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">No. WhatsApp Aktif *</label>
                        <input type="text" name="whatsapp" required placeholder="08xxxxxxxxxx" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Instagram / Website</label>
                        <input type="text" name="instagram_or_web" placeholder="@akunusaha / web.id" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ceritakan Produk / Layanan Usahamu *</label>
                    <textarea name="description" rows="3" required placeholder="Jelaskan produk unggulan dan kebutuhan pengembangan usahamu..." class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" data-close-umkm-modal class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-bold text-white shadow-lg shadow-blue-600/25 hover:bg-blue-700 transition cursor-pointer">Kirim Pendaftaran</button>
                </div>
            </form>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
