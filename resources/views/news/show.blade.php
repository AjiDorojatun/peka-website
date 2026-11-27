@extends('layouts.app')

@section('title', $post->title . ' — Portal Berita PEKA')

@section('content')
<article class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
    <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 hover:underline">
        ← Kembali ke Portal Berita
    </a>

    <header class="mt-5 space-y-4">
        <div class="flex flex-wrap items-center gap-2.5 text-xs">
            <span class="rounded-full bg-amber-400 px-3 py-1 font-extrabold text-slate-950">{{ $post->category }}</span>
            <span class="text-slate-500 font-semibold">{{ $post->published_at?->translatedFormat('d F Y') }}</span>
            <span class="text-slate-400">•</span>
            <span class="text-slate-500 font-semibold">{{ $post->reading_minutes }} menit baca</span>
            <span class="text-slate-400">•</span>
            <span class="text-slate-500 font-semibold">{{ $post->views_count }} kali dibaca</span>
        </div>

        <h1 class="font-display text-3xl font-bold leading-tight text-[#071330] sm:text-4xl lg:text-5xl">
            {{ $post->title }}
        </h1>

        <p class="text-lg leading-relaxed text-slate-600 font-medium">
            {{ $post->excerpt }}
        </p>

        <div class="flex items-center justify-between border-y border-slate-200 py-3 text-xs text-slate-600">
            <span>Ditulis oleh <strong class="text-slate-900">{{ $post->author?->name ?? 'Redaksi PEKA' }}</strong></span>
            <button type="button" onclick="navigator.clipboard.writeText(window.location.href); this.textContent='Link Disalin ✓';" class="rounded-full bg-slate-100 px-3.5 py-1.5 font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-700 cursor-pointer">
                Bagikan Link
            </button>
        </div>
    </header>

    @if($post->cover_image)
        <div class="mt-8 overflow-hidden rounded-3xl border border-slate-200 shadow-md">
            <img src="{{ asset('storage/' . $post->cover_image) }}" alt="{{ $post->title }}" class="w-full max-h-[460px] object-cover">
        </div>
    @endif

    <div class="mt-8 space-y-5 text-base leading-relaxed text-slate-800 sm:text-lg">
        @foreach(explode("\n", (string) $post->content) as $paragraph)
            @if(trim($paragraph) !== '')
                <p>{{ trim($paragraph) }}</p>
            @endif
        @endforeach
    </div>

    <div class="mt-12 rounded-3xl bg-[#071330] p-7 text-white flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold text-amber-300">TERTARIK BERKOLABORASI DENGAN PEKA?</p>
            <h3 class="font-display text-xl font-bold">Daftarkan UMKM atau kirim aspirasimu sekarang!</h3>
        </div>
        <div class="flex gap-2.5 shrink-0">
            <button type="button" data-open-umkm-modal class="rounded-full bg-amber-400 px-5 py-2.5 text-xs font-extrabold text-slate-950 hover:bg-amber-300 cursor-pointer">Gabung UMKM</button>
            <a href="{{ route('ruang-peka') }}" class="rounded-full border border-white/25 px-5 py-2.5 text-xs font-bold text-white hover:bg-white/10">Ruang PEKA</a>
        </div>
    </div>

    @if($relatedPosts->count())
        <section class="mt-14">
            <h2 class="font-display text-2xl font-bold text-[#071330] mb-6">Bacaan Terkait</h2>
            <div class="grid gap-5 sm:grid-cols-3">
                @foreach($relatedPosts as $rel)
                    <a href="{{ route('news.show', $rel) }}" class="rounded-2xl border border-slate-200 bg-white p-5 hover:border-blue-400 transition">
                        <span class="text-[11px] font-bold text-blue-600">{{ $rel->category }}</span>
                        <h3 class="mt-2 font-display text-base font-bold text-[#071330] leading-snug">{{ $rel->title }}</h3>
                        <p class="mt-2 text-xs text-slate-500">{{ $rel->published_at?->translatedFormat('d M Y') }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</article>
@endsection
