@extends('layouts.app')

@section('title', 'PEKA (Partai Ekonomi Kerakyatan) — Rakyat Berdaya, Ekonomi Berjaya')

@section('content')
@php
    $who = $profiles->get('who_are_we');
    $ideology = $profiles->get('ideology');
    $vision = $profiles->get('vision');
    $mission = $profiles->get('mission');
    $focus = $profiles->get('focus');
    $closing = $profiles->get('closing_cta');
    $ruang = $profiles->get('ruang_peka');
@endphp

<!-- Flash Alerts -->
@if(session('aspiration_success') || session('partner_success') || $errors->any())
<div class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
    @if(session('aspiration_success'))
        <div class="mb-3 flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-semibold text-emerald-900 shadow-sm">
            <span>✅ {{ session('aspiration_success') }}</span>
            <a href="#ruang-peka" class="underline font-bold">Lihat Ruang PEKA</a>
        </div>
    @endif
    @if(session('partner_success'))
        <div class="mb-3 flex items-center justify-between rounded-2xl border border-blue-200 bg-blue-50 px-5 py-3.5 text-sm font-semibold text-blue-900 shadow-sm">
            <span>🚀 {{ session('partner_success') }}</span>
            <a href="{{ route('umkm.directory') }}" class="underline font-bold">Buka Direktori UMKM</a>
        </div>
    @endif
    @if($errors->any())
        <div class="mb-3 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-3.5 text-sm text-rose-900 shadow-sm">
            <p class="font-bold">Mohon periksa kembali isian formulir:</p>
            <ul class="mt-1 list-disc list-inside text-xs">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
@endif

<!-- 1. HERO SECTION -->
<section class="relative overflow-hidden bg-[#071330] text-white peka-grid-bg">
    <div class="pointer-events-none absolute -top-24 -left-24 h-96 w-96 rounded-full bg-blue-600/30 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 right-0 h-96 w-96 rounded-full bg-amber-400/20 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
        <div class="grid items-center gap-12 lg:grid-cols-12">
            <div class="lg:col-span-7 space-y-7">
                <div class="inline-flex items-center gap-2 rounded-full border border-amber-300/30 bg-amber-400/10 px-4 py-1.5 text-xs font-bold tracking-wide text-amber-300">
                    <span class="h-2 w-2 rounded-full bg-amber-300 animate-pulse"></span>
                    <span>PARTAI EKONOMI KERAKYATAN • GERAKAN UMKM DIGITAL</span>
                </div>

                <h1 class="font-display text-4xl font-bold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl">
                    Rakyat Berdaya,<br>
                    <span class="peka-gradient-text">Ekonomi Berjaya.</span>
                </h1>

                <p class="max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg">
                    Wadah kolaborasi modern untuk <strong class="text-white">pelaku UMKM, pengusaha komersial, dan perintis usaha</strong>. Menghadirkan pemberdayaan nyata, akses pasar lokal, dan akselerasi teknologi digital agar usaha rakyat naik kelas.
                </p>

                <div class="flex flex-wrap items-center gap-3.5 pt-1">
                    <a href="#ruang-peka" class="inline-flex items-center gap-2 rounded-full bg-amber-400 px-6 py-3.5 text-sm font-extrabold text-slate-950 shadow-lg shadow-amber-400/25 transition hover:-translate-y-0.5 hover:bg-amber-300">
                        <span>Suarakan di Ruang PEKA</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                    </a>
                    <button type="button" data-open-umkm-modal class="inline-flex items-center gap-2 rounded-full border border-sky-400/40 bg-blue-600/25 px-6 py-3.5 text-sm font-bold text-white backdrop-blur transition hover:bg-blue-600/45 cursor-pointer">
                        <span>Daftarkan Usahamu</span>
                    </button>
                    <a href="#tentang" class="inline-flex items-center gap-1.5 px-3 py-3 text-sm font-semibold text-slate-300 hover:text-amber-300 transition">
                        <span>Kenalan Dulu, Yuk! ↓</span>
                    </a>
                </div>

                <!-- Live Stats Pills -->
                <div class="grid grid-cols-2 gap-3 pt-4 sm:grid-cols-4">
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-3.5 backdrop-blur">
                        <p class="font-display text-2xl font-bold text-amber-300">{{ $stats['programs'] }}</p>
                        <p class="text-[11px] font-medium text-slate-300">Pilar Gerakan Aktif</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-3.5 backdrop-blur">
                        <p class="font-display text-2xl font-bold text-sky-300">{{ $stats['partners'] }}+</p>
                        <p class="text-[11px] font-medium text-slate-300">Mitra UMKM Terkurasi</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-3.5 backdrop-blur">
                        <p class="font-display text-2xl font-bold text-amber-300">{{ $stats['aspirations'] }}+</p>
                        <p class="text-[11px] font-medium text-slate-300">Aspirasi Ruang PEKA</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-3.5 backdrop-blur">
                        <p class="font-display text-2xl font-bold text-white">{{ $stats['posts'] }}</p>
                        <p class="text-[11px] font-medium text-slate-300">Berita &amp; Edukasi</p>
                    </div>
                </div>
            </div>

            <!-- Hero Visual Card -->
            <div class="lg:col-span-5">
                <div class="relative rounded-[2rem] border border-white/15 bg-gradient-to-br from-blue-600/25 via-slate-900/80 to-amber-400/15 p-7 shadow-2xl backdrop-blur-xl">
                    <div class="flex items-center justify-between mb-6">
                        <span class="rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold tracking-wider text-sky-300">RUANG PEKA HUB</span>
                        <span class="rounded-full bg-amber-400 px-3 py-1 text-[11px] font-extrabold text-slate-950">EKONOMI KERAKYATAN</span>
                    </div>

                    <div class="flex justify-center py-4">
                        <img src="{{ asset('images/peka-logo.png') }}" alt="Logo Resmi PEKA" class="h-44 w-auto object-contain drop-shadow-[0_12px_32px_rgba(56,189,248,0.28)]">
                    </div>

                    <div class="mt-6 space-y-3 rounded-2xl border border-white/10 bg-[#071330]/80 p-4">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-amber-300">Fokus Utama</span>
                            <span class="text-slate-300">UMKM • Perintis • Pengusaha Lokal</span>
                        </div>
                        <p class="text-sm font-medium leading-relaxed text-slate-200">
                            “Dari Aspirasi, Menjadi Aksi. Bersama PEKA, saatnya usaha lokal naik kelas dan ekonomi kerakyatan semakin kuat.”
                        </p>
                        <div class="flex flex-wrap gap-2 pt-1">
                            <span class="rounded-lg bg-blue-500/20 px-2.5 py-1 text-[11px] font-semibold text-sky-300">#PEKADigitalisasi</span>
                            <span class="rounded-lg bg-amber-400/20 px-2.5 py-1 text-[11px] font-semibold text-amber-300">#PEKAMarket</span>
                            <span class="rounded-lg bg-sky-400/20 px-2.5 py-1 text-[11px] font-semibold text-sky-200">#PEKAEdukasi</span>
                            <span class="rounded-lg bg-indigo-400/20 px-2.5 py-1 text-[11px] font-semibold text-indigo-200">#PEKAConnect</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. WHO ARE WE & OUR IDEOLOGY (Bento Grid) -->
<section id="tentang" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="grid gap-6 lg:grid-cols-12">
        <!-- WHO ARE WE -->
        <div class="lg:col-span-7 rounded-[2rem] border border-blue-100 bg-white p-8 sm:p-10 shadow-sm relative overflow-hidden">
            <div class="absolute top-0 right-0 h-32 w-32 rounded-bl-full bg-blue-50"></div>
            <span class="relative inline-flex items-center gap-2 rounded-full bg-blue-100 px-3.5 py-1 text-xs font-extrabold tracking-wider text-blue-700">
                {{ $who?->eyebrow ?? 'WHO ARE WE?' }}
            </span>
            <h2 class="relative mt-4 font-display text-3xl font-bold tracking-tight text-[#071330] sm:text-4xl">
                {{ $who?->title ?? 'KENALAN DULU, YUK!' }}
            </h2>
            <div class="relative mt-5 space-y-4 text-base leading-relaxed text-slate-600">
                @foreach(explode("\n", (string) ($who?->content ?? '')) as $paragraph)
                    @if(trim($paragraph) !== '')
                        <p>{{ trim($paragraph) }}</p>
                    @endif
                @endforeach
            </div>
            @if(!empty($who?->items))
                <div class="relative mt-7 flex flex-wrap gap-2.5">
                    @foreach($who->items as $pill)
                        @if(is_string($pill))
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-blue-200 bg-blue-50/70 px-3.5 py-1.5 text-xs font-bold text-blue-800">
                                <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                                {{ $pill }}
                            </span>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        <!-- OUR IDEOLOGY -->
        <div class="lg:col-span-5 rounded-[2rem] bg-gradient-to-br from-blue-600 to-[#0B2568] p-8 sm:p-10 text-white shadow-xl relative overflow-hidden">
            <div class="absolute -bottom-10 -right-10 h-44 w-44 rounded-full bg-amber-400/20 blur-2xl"></div>
            <span class="inline-flex items-center gap-2 rounded-full bg-amber-400 px-3.5 py-1 text-xs font-extrabold tracking-wider text-slate-950">
                {{ $ideology?->eyebrow ?? 'OUR IDEOLOGY' }}
            </span>
            <h2 class="mt-4 font-display text-3xl font-bold tracking-tight">
                {{ $ideology?->title ?? 'APA YANG KAMI PERCAYAI?' }}
            </h2>
            <div class="mt-5 space-y-4 text-sm sm:text-base leading-relaxed text-blue-100">
                @foreach(explode("\n", (string) ($ideology?->content ?? '')) as $paragraph)
                    @if(trim($paragraph) !== '')
                        <p>{{ trim($paragraph) }}</p>
                    @endif
                @endforeach
            </div>
            @if(!empty($ideology?->items))
                <ul class="mt-6 space-y-2.5 border-t border-white/15 pt-5 text-sm">
                    @foreach($ideology->items as $item)
                        @if(is_string($item))
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1 flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-amber-400 text-[10px] font-black text-slate-950">✓</span>
                                <span class="text-white/95 font-medium">{{ $item }}</span>
                            </li>
                        @endif
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</section>

<!-- 3. OUR VISION & OUR MISSION -->
<section id="visi-misi" class="bg-[#071330] py-20 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-12 items-start">
            <!-- VISION -->
            <div class="lg:col-span-5 rounded-[2rem] border border-amber-300/25 bg-gradient-to-br from-amber-400/15 via-white/5 to-transparent p-8 sm:p-10">
                <span class="inline-block rounded-full bg-amber-400/20 border border-amber-300/40 px-3.5 py-1 text-xs font-extrabold tracking-wider text-amber-300">
                    {{ $vision?->eyebrow ?? 'OUR VISION (VISI)' }}
                </span>
                <h2 class="mt-4 font-display text-3xl font-bold sm:text-4xl">
                    {{ $vision?->title ?? 'APA TUJUAN KAMI?' }}
                </h2>
                <p class="mt-5 text-lg font-medium leading-relaxed text-slate-100">
                    “{{ $vision?->content }}”
                </p>
                @if(!empty($vision?->items))
                    <div class="mt-6 space-y-2.5">
                        @foreach($vision->items as $vItem)
                            @if(is_string($vItem))
                                <div class="flex items-center gap-2.5 rounded-xl bg-white/5 px-4 py-2.5 text-sm text-sky-200 border border-white/10">
                                    <span class="text-amber-300 font-bold">✦</span>
                                    <span>{{ $vItem }}</span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- MISSION -->
            <div class="lg:col-span-7 space-y-6">
                <div>
                    <span class="inline-block rounded-full bg-sky-400/20 border border-sky-400/40 px-3.5 py-1 text-xs font-extrabold tracking-wider text-sky-300">
                        {{ $mission?->eyebrow ?? 'OUR MISSION (MISI)' }}
                    </span>
                    <h2 class="mt-3 font-display text-3xl font-bold sm:text-4xl">
                        {{ $mission?->title ?? 'APA YANG KAMI PERJUANGKAN?' }}
                    </h2>
                    <p class="mt-2 text-sm sm:text-base text-slate-300">{{ $mission?->content }}</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach(($mission?->items ?? []) as $idx => $mItem)
                        @if(is_string($mItem))
                            <div class="group rounded-2xl border border-white/10 bg-white/5 p-6 transition hover:border-amber-300/50 hover:bg-white/10">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="font-display text-2xl font-extrabold text-amber-300">0{{ $idx + 1 }}</span>
                                    <span class="h-2 w-2 rounded-full bg-sky-400 group-hover:bg-amber-300 transition"></span>
                                </div>
                                <p class="text-base font-semibold leading-snug text-white">{{ $mItem }}</p>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. OUR FOCUS + INTERACTIVE DIGITAL READINESS CHECKER -->
<section id="fokus" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="grid gap-8 lg:grid-cols-12 items-center">
        <div class="lg:col-span-6 space-y-5">
            <span class="inline-block rounded-full bg-amber-100 px-3.5 py-1 text-xs font-extrabold tracking-wider text-amber-800">
                {{ $focus?->eyebrow ?? 'OUR FOCUS' }}
            </span>
            <h2 class="font-display text-3xl font-bold tracking-tight text-[#071330] sm:text-4xl">
                {{ $focus?->title ?? 'KENAPA UMKM?' }}
            </h2>
            <div class="space-y-4 text-base leading-relaxed text-slate-600">
                @foreach(explode("\n", (string) ($focus?->content ?? '')) as $paragraph)
                    @if(trim($paragraph) !== '')
                        <p>{{ trim($paragraph) }}</p>
                    @endif
                @endforeach
            </div>
            <div class="grid gap-3 sm:grid-cols-2 pt-2">
                @foreach(($focus?->items ?? []) as $fItem)
                    @if(is_array($fItem))
                        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                            <p class="text-xs font-extrabold uppercase tracking-wider text-blue-600">{{ $fItem['label'] ?? '' }}</p>
                            <p class="mt-1 text-sm font-medium text-slate-700">{{ $fItem['value'] ?? '' }}</p>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        <!-- Interactive Mini Tool: Cek Skor Digital UMKM -->
        <div class="lg:col-span-6">
            <div class="rounded-[2rem] border border-blue-200 bg-gradient-to-br from-blue-50 via-white to-amber-50 p-7 sm:p-9 shadow-lg">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <span class="rounded-full bg-blue-600 px-3 py-1 text-[11px] font-bold text-white">FITUR INTERAKTIF</span>
                        <h3 class="mt-2 font-display text-xl font-bold text-[#071330]">Cek Skor Kesiapan Digital UMKM-mu!</h3>
                    </div>
                    <div class="text-right">
                        <span id="digital-score-value" class="font-display text-3xl font-extrabold text-blue-600">0%</span>
                    </div>
                </div>

                <div class="mt-4 h-2.5 w-full overflow-hidden rounded-full bg-slate-200">
                    <div id="digital-score-bar" class="h-full rounded-full bg-gradient-to-r from-blue-600 to-amber-400 transition-all duration-300" style="width: 0%"></div>
                </div>

                <div class="mt-5 space-y-2.5">
                    <label class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 cursor-pointer hover:border-blue-400">
                        <input type="checkbox" data-digital-check class="h-4 w-4 rounded accent-blue-600">
                        <span>Sudah punya QRIS / metode pembayaran non-tunai</span>
                    </label>
                    <label class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 cursor-pointer hover:border-blue-400">
                        <input type="checkbox" data-digital-check class="h-4 w-4 rounded accent-blue-600">
                        <span>Punya katalog online (WhatsApp Business / IG / Marketplace)</span>
                    </label>
                    <label class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 cursor-pointer hover:border-blue-400">
                        <input type="checkbox" data-digital-check class="h-4 w-4 rounded accent-blue-600">
                        <span>Sudah pakai pencatatan kas &amp; stok digital</span>
                    </label>
                    <label class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 cursor-pointer hover:border-blue-400">
                        <input type="checkbox" data-digital-check class="h-4 w-4 rounded accent-blue-600">
                        <span>Memiliki legalitas usaha (NIB / PIRT / Halal)</span>
                    </label>
                </div>

                <div class="mt-5 rounded-2xl bg-[#071330] p-4 text-white">
                    <p id="digital-score-title" class="text-sm font-extrabold text-amber-300">Tahap Perintis — Mulai dari PEKA Digitalisasi!</p>
                    <p id="digital-score-desc" class="mt-1 text-xs leading-relaxed text-slate-300">Yuk ikut bootcamp setup QRIS, katalog WhatsApp, dan pencatatan kas dasar gratis bareng PEKA.</p>
                    <button type="button" data-open-umkm-modal class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-amber-400 px-4 py-2 text-xs font-extrabold text-slate-950 hover:bg-amber-300 transition cursor-pointer">
                        Ikut Pendampingan Sekarang →
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. OUR MOVEMENT (4 PILAR GERAKAN PEKA) -->
<section id="gerakan" class="bg-slate-100/80 py-20 border-y border-slate-200">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <span class="inline-block rounded-full bg-blue-100 px-3.5 py-1 text-xs font-extrabold tracking-wider text-blue-700">OUR MOVEMENT</span>
            <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-[#071330] sm:text-4xl">APA YANG AKAN KAMI LAKUKAN?</h2>
            <p class="mt-3 text-base text-slate-600">
                Melalui gerakan PEKA, kami menghadirkan empat program terintegrasi sebagai upaya mendukung UMKM agar lebih berkembang dan terhubung dengan peluang ekonomi digital.
            </p>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2">
            @foreach($programs as $program)
                @php
                    $isYellow = $program->accent_color === 'yellow';
                    $badgeClass = $isYellow
                        ? 'bg-amber-100 text-amber-900 border-amber-200'
                        : 'bg-blue-100 text-blue-800 border-blue-200';
                    $topBorder = $isYellow ? 'border-t-4 border-t-amber-400' : 'border-t-4 border-t-blue-600';
                @endphp
                <div class="group flex flex-col justify-between rounded-3xl border border-slate-200 {{ $topBorder }} bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="rounded-full border {{ $badgeClass }} px-3 py-1 text-xs font-extrabold">{{ $program->badge ?? 'Gerakan PEKA' }}</span>
                            <span class="text-xs font-semibold text-slate-400">{{ $program->target_audience }}</span>
                        </div>

                        <h3 class="mt-4 font-display text-2xl font-bold text-[#071330] group-hover:text-blue-600 transition">
                            {{ $program->name }}
                        </h3>
                        <p class="mt-1 text-sm font-bold text-blue-600">{{ $program->tagline }}</p>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $program->description }}</p>

                        @if(!empty($program->benefits))
                            <ul class="mt-5 space-y-2 border-t border-slate-100 pt-4">
                                @foreach($program->benefits as $benefit)
                                    <li class="flex items-start gap-2 text-xs font-semibold text-slate-700">
                                        <span class="mt-0.5 text-amber-500">★</span>
                                        <span>{{ $benefit }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div class="mt-6 flex items-center justify-between pt-4 border-t border-slate-100">
                        <button type="button" data-open-umkm-modal data-program-id="{{ $program->id }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#071330] px-4 py-2 text-xs font-bold text-white transition hover:bg-blue-600 cursor-pointer">
                            <span>Gabung {{ $program->name }}</span>
                            <span>→</span>
                        </button>
                        <a href="{{ route('umkm.directory', ['program_id' => $program->id]) }}" class="text-xs font-bold text-slate-500 hover:text-blue-600">Lihat Mitra →</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 6. DIREKTORI MITRA UMKM & AGENDA TERDEKAT -->
<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
        <div>
            <span class="inline-block rounded-full bg-amber-100 px-3.5 py-1 text-xs font-extrabold tracking-wider text-amber-800">ETALASE &amp; JEJARING LOKAL</span>
            <h2 class="mt-3 font-display text-3xl font-bold text-[#071330]">Mitra UMKM &amp; Agenda Gerakan</h2>
        </div>
        <a href="{{ route('umkm.directory') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-blue-600 hover:text-blue-800">
            Jelajahi Semua Direktori &amp; Agenda →
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        <!-- UMKM Grid -->
        <div class="lg:col-span-8 grid gap-4 sm:grid-cols-2">
            @foreach($partners as $partner)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:border-blue-300 transition">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="inline-block rounded-md bg-blue-50 px-2.5 py-0.5 text-[11px] font-bold text-blue-700">{{ $partner->sector }}</span>
                            @if($partner->status === 'featured')
                                <span class="ml-1 inline-block rounded-md bg-amber-100 px-2 py-0.5 text-[11px] font-extrabold text-amber-800">Unggulan</span>
                            @endif
                        </div>
                        <span class="text-[11px] font-semibold text-slate-500">📍 {{ $partner->city }}</span>
                    </div>
                    <h3 class="mt-3 font-display text-lg font-bold text-[#071330]">{{ $partner->business_name }}</h3>
                    <p class="text-xs font-semibold text-slate-500">{{ $partner->owner_name }} • {{ $partner->business_scale }}</p>
                    <p class="mt-2 text-xs leading-relaxed text-slate-600 line-clamp-2">{{ $partner->description }}</p>
                    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                        <span class="font-bold text-blue-600">{{ $partner->program?->name ?? 'Ekosistem PEKA' }}</span>
                        @if($partner->instagram_or_web)
                            <span class="font-semibold text-slate-500">{{ $partner->instagram_or_web }}</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Upcoming Events -->
        <div class="lg:col-span-4 space-y-4">
            <div class="rounded-3xl bg-[#071330] p-6 text-white">
                <h3 class="font-display text-lg font-bold text-amber-300">Agenda Terdekat PEKA</h3>
                <p class="mt-1 text-xs text-slate-300">Workshop, temu bisnis, dan klinik digital untuk UMKM.</p>

                <div class="mt-5 space-y-4">
                    @forelse($events as $event)
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <div class="flex items-center justify-between text-[11px] font-bold">
                                <span class="text-sky-300">{{ $event->event_type }}</span>
                                <span class="text-amber-300">{{ $event->event_date->translatedFormat('d M Y') }}</span>
                            </div>
                            <h4 class="mt-1.5 text-sm font-bold text-white leading-snug">{{ $event->title }}</h4>
                            <p class="mt-1 text-xs text-slate-300">📍 {{ $event->location }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada agenda terdekat.</p>
                    @endforelse
                </div>

                <button type="button" data-open-umkm-modal class="mt-5 w-full rounded-xl bg-amber-400 py-2.5 text-xs font-extrabold text-slate-950 hover:bg-amber-300 transition cursor-pointer">
                    Daftar Ikut Kegiatan PEKA
                </button>
            </div>
        </div>
    </div>
</section>

<!-- 7. PORTAL BERITA & PUSAT INFORMASI -->
<section class="bg-slate-100/80 py-20 border-t border-slate-200">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <span class="inline-block rounded-full bg-blue-100 px-3.5 py-1 text-xs font-extrabold tracking-wider text-blue-700">PORTAL BERITA &amp; PUSAT INFORMASI</span>
                <h2 class="mt-3 font-display text-3xl font-bold text-[#071330]">Kabar Gerakan &amp; Wawasan UMKM</h2>
            </div>
            <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-blue-600 hover:text-blue-800">
                Semua Berita &amp; Artikel →
            </a>
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            @if($featuredPost)
                <article class="lg:col-span-6 group rounded-3xl border border-slate-200 bg-white overflow-hidden shadow-sm hover:shadow-xl transition flex flex-col justify-between">
                    <div class="relative h-56 bg-gradient-to-br from-[#071330] via-blue-700 to-sky-500 p-6 flex flex-col justify-between text-white">
                        @if($featuredPost->cover_image)
                            <img src="{{ asset('storage/' . $featuredPost->cover_image) }}" alt="{{ $featuredPost->title }}" class="absolute inset-0 h-full w-full object-cover opacity-35">
                        @endif
                        <div class="relative flex items-center justify-between">
                            <span class="rounded-full bg-amber-400 px-3 py-1 text-[11px] font-extrabold text-slate-950">UTAMA • {{ $featuredPost->category }}</span>
                            <span class="text-xs font-medium text-white/90">{{ $featuredPost->published_at?->translatedFormat('d M Y') }}</span>
                        </div>
                        <h3 class="relative font-display text-2xl font-bold leading-snug group-hover:text-amber-300 transition">
                            <a href="{{ route('news.show', $featuredPost) }}">{{ $featuredPost->title }}</a>
                        </h3>
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <p class="text-sm leading-relaxed text-slate-600">{{ $featuredPost->excerpt }}</p>
                        <div class="mt-5 flex items-center justify-between text-xs font-bold text-slate-500 pt-4 border-t border-slate-100">
                            <span>⏱ {{ $featuredPost->reading_minutes }} menit baca • {{ $featuredPost->views_count }} views</span>
                            <a href="{{ route('news.show', $featuredPost) }}" class="text-blue-600 hover:underline">Baca Selengkapnya →</a>
                        </div>
                    </div>
                </article>
            @endif

            <div class="lg:col-span-6 space-y-4">
                @foreach($latestPosts as $post)
                    <article class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:border-blue-300 transition">
                        <div class="flex items-center justify-between text-xs mb-2">
                            <span class="rounded-full bg-blue-50 px-2.5 py-0.5 font-bold text-blue-700">{{ $post->category }}</span>
                            <span class="text-slate-400 font-medium">{{ $post->published_at?->translatedFormat('d M Y') }}</span>
                        </div>
                        <h3 class="font-display text-lg font-bold text-[#071330] group-hover:text-blue-600 transition">
                            <a href="{{ route('news.show', $post) }}">{{ $post->title }}</a>
                        </h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600 line-clamp-2">{{ $post->excerpt }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- 8. RUANG PEKA (INTERAKTIF ASPIRASI -> AKSI) -->
<section id="ruang-peka" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="rounded-[2.25rem] border border-blue-200 bg-gradient-to-br from-[#071330] via-[#0B2259] to-[#113380] p-6 sm:p-12 text-white shadow-2xl">
        <div class="grid gap-10 lg:grid-cols-12">
            <!-- Form Aspirasi -->
            <div class="lg:col-span-5 space-y-5">
                <span class="inline-flex items-center gap-2 rounded-full bg-amber-400 px-3.5 py-1 text-xs font-extrabold text-slate-950">
                    {{ $ruang?->eyebrow ?? 'RUANG PEKA' }}
                </span>
                <h2 class="font-display text-3xl font-bold">{{ $ruang?->title ?? 'Dari Aspirasi, Menjadi Aksi.' }}</h2>
                <p class="text-sm leading-relaxed text-blue-100">
                    {{ $ruang?->content }}
                </p>

                <form action="{{ route('aspirations.store') }}" method="POST" class="space-y-3.5 rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur">
                    @csrf
                    <div class="grid gap-3 sm:grid-cols-2">
                        <input type="text" name="sender_name" required placeholder="Namamu *" class="w-full rounded-xl border border-white/20 bg-white/95 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none">
                        <input type="text" name="city" required placeholder="Kota / Daerah *" class="w-full rounded-xl border border-white/20 bg-white/95 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none">
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <input type="text" name="business_name" placeholder="Nama Usaha (opsional)" class="w-full rounded-xl border border-white/20 bg-white/95 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none">
                        <select name="business_type" required class="w-full rounded-xl border border-white/20 bg-white/95 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none">
                            @foreach(\App\Models\Aspiration::BUSINESS_TYPES as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <select name="category" required class="w-full rounded-xl border border-white/20 bg-white/95 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none">
                            @foreach(\App\Models\Aspiration::CATEGORIES as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="contact_whatsapp" placeholder="WhatsApp (opsional)" class="w-full rounded-xl border border-white/20 bg-white/95 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none">
                    </div>
                    <input type="text" name="title" required placeholder="Judul Aspirasi / Usulan *" class="w-full rounded-xl border border-white/20 bg-white/95 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none">
                    <textarea name="message" rows="3" required placeholder="Ceritakan tantangan atau ide aksi ekonomimu... *" class="w-full rounded-xl border border-white/20 bg-white/95 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none"></textarea>
                    <button type="submit" class="w-full rounded-xl bg-amber-400 py-3 text-sm font-extrabold text-slate-950 shadow-lg hover:bg-amber-300 transition cursor-pointer">
                        Kirim Aspirasi ke Ruang PEKA →
                    </button>
                </form>
            </div>

            <!-- Public Aspirations Board -->
            <div class="lg:col-span-7 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-display text-xl font-bold text-amber-300">Suara Pelaku Usaha Terbaru</h3>
                    <a href="{{ route('ruang-peka') }}" class="text-xs font-bold text-sky-300 hover:text-white underline">Lihat Semua Aspirasi →</a>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach($aspirations as $asp)
                        @php
                            $statusColors = [
                                'baru' => 'bg-slate-100 text-slate-700',
                                'ditinjau' => 'bg-sky-100 text-sky-800',
                                'dalam_aksi' => 'bg-amber-100 text-amber-900',
                                'selesai' => 'bg-emerald-100 text-emerald-800',
                            ];
                            $upvotedIds = session('upvoted_aspirations', []);
                            $isUpvoted = in_array($asp->id, $upvotedIds, true);
                        @endphp
                        <div class="flex flex-col justify-between rounded-2xl bg-white p-5 text-slate-900 shadow-lg">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-[11px]">
                                    <span class="rounded-full bg-blue-50 px-2.5 py-0.5 font-bold text-blue-700">{{ $asp->category }}</span>
                                    <span class="rounded-full px-2.5 py-0.5 font-bold {{ $statusColors[$asp->status] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ \App\Models\Aspiration::STATUSES[$asp->status] ?? $asp->status }}
                                    </span>
                                </div>
                                <h4 class="mt-3 font-display text-base font-bold text-[#071330] leading-snug">{{ $asp->title }}</h4>
                                <p class="mt-1.5 text-xs leading-relaxed text-slate-600 line-clamp-3">{{ $asp->message }}</p>

                                @if($asp->admin_response)
                                    <div class="mt-3 rounded-xl bg-blue-50/90 border border-blue-100 p-2.5 text-[11px] text-blue-900">
                                        <span class="font-extrabold">Respon PEKA:</span> {{ \Illuminate\Support\Str::limit($asp->admin_response, 110) }}
                                    </div>
                                @endif
                            </div>

                            <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
                                <div class="text-[11px] text-slate-500">
                                    <span class="font-bold text-slate-700">{{ $asp->sender_name }}</span> • {{ $asp->city }}
                                </div>
                                <button type="button" data-upvote-url="{{ route('aspirations.upvote', $asp) }}" class="inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs transition cursor-pointer {{ $isUpvoted ? 'bg-amber-400 text-slate-950 font-bold' : 'bg-slate-100 text-slate-700 hover:bg-amber-200 font-semibold' }}">
                                    <span>▲ Dukung</span>
                                    <span data-upvote-count>{{ $asp->upvotes }}</span>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 9. CLOSING CTA BANNER -->
<section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
    <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-amber-400 via-amber-300 to-yellow-300 px-6 py-12 sm:px-12 sm:py-16 text-[#071330] shadow-xl">
        <div class="relative z-10 max-w-3xl space-y-4">
            <span class="inline-block rounded-full bg-[#071330] px-4 py-1 text-xs font-extrabold tracking-wider text-amber-300">
                {{ $closing?->eyebrow ?? 'EKONOMI KUAT, RAKYAT BERDAYA!' }}
            </span>
            <h2 class="font-display text-3xl font-bold sm:text-4xl">{{ $closing?->title ?? 'Saatnya Usaha Lokal Naik Kelas!' }}</h2>
            <div class="space-y-2 text-base font-medium text-slate-900">
                @foreach(explode("\n", (string) ($closing?->content ?? '')) as $paragraph)
                    @if(trim($paragraph) !== '')
                        <p>{{ trim($paragraph) }}</p>
                    @endif
                @endforeach
            </div>
            <div class="flex flex-wrap gap-3 pt-3">
                <button type="button" data-open-umkm-modal class="rounded-full bg-[#071330] px-6 py-3.5 text-sm font-extrabold text-white shadow-lg hover:bg-blue-700 transition cursor-pointer">
                    Gabung Mitra UMKM PEKA
                </button>
                <a href="{{ route('ruang-peka') }}" class="rounded-full border-2 border-[#071330] px-6 py-3.5 text-sm font-extrabold text-[#071330] hover:bg-[#071330] hover:text-white transition">
                    Buka Ruang PEKA
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
