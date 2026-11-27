@extends('layouts.app')

@section('title', 'Portal Berita & Informasi — PEKA')

@section('content')
<section class="bg-[#071330] py-14 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <span class="inline-block rounded-full bg-amber-400 px-3.5 py-1 text-xs font-extrabold text-slate-950">PORTAL BERITA &amp; PUSAT INFORMASI</span>
        <h1 class="mt-3 font-display text-3xl font-bold sm:text-5xl">Kabar Gerakan, Kisah UMKM &amp; Edukasi</h1>
        <p class="mt-2 max-w-2xl text-sm sm:text-base text-slate-300">Berita terbaru Partai Ekonomi Kerakyatan, strategi bisnis praktis untuk perintis usaha, hingga liputan aksi pemberdayaan lokal.</p>

        <form action="{{ route('news.index') }}" method="GET" class="mt-7 flex flex-col sm:flex-row gap-3">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari artikel, topik UMKM, atau kebijakan..." class="flex-1 rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-white placeholder:text-slate-300 focus:border-amber-300 focus:outline-none">
            <select name="category" class="rounded-2xl border border-white/15 bg-[#0D1E4A] px-4 py-3 text-sm text-white focus:outline-none">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-2xl bg-amber-400 px-6 py-3 text-sm font-extrabold text-slate-950 hover:bg-amber-300 transition cursor-pointer">Cari</button>
        </form>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    @if($posts->count())
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($posts as $post)
                <article class="group flex flex-col justify-between rounded-3xl border border-slate-200 bg-white overflow-hidden shadow-sm hover:-translate-y-1 hover:shadow-xl transition">
                    <div>
                        <div class="relative h-44 bg-gradient-to-br from-[#071330] to-blue-600 p-5 flex flex-col justify-between text-white">
                            @if($post->cover_image)
                                <img src="{{ asset('storage/' . $post->cover_image) }}" alt="{{ $post->title }}" class="absolute inset-0 h-full w-full object-cover opacity-40">
                            @endif
                            <div class="relative flex items-center justify-between">
                                <span class="rounded-full bg-amber-400 px-3 py-0.5 text-[11px] font-extrabold text-slate-950">{{ $post->category }}</span>
                                @if($post->is_featured)
                                    <span class="rounded-full bg-white/20 px-2.5 py-0.5 text-[10px] font-bold">Featured</span>
                                @endif
                            </div>
                            <span class="relative text-xs font-medium text-white/90">{{ $post->published_at?->translatedFormat('d M Y') }}</span>
                        </div>
                        <div class="p-6">
                            <h2 class="font-display text-xl font-bold text-[#071330] group-hover:text-blue-600 transition leading-snug">
                                <a href="{{ route('news.show', $post) }}">{{ $post->title }}</a>
                            </h2>
                            <p class="mt-2.5 text-sm leading-relaxed text-slate-600 line-clamp-3">{{ $post->excerpt }}</p>
                        </div>
                    </div>
                    <div class="px-6 pb-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-slate-500">
                        <span>⏱ {{ $post->reading_minutes }} mnt • {{ $post->views_count }} views</span>
                        <a href="{{ route('news.show', $post) }}" class="text-blue-600 hover:underline">Baca →</a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $posts->links() }}
        </div>
    @else
        <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center">
            <p class="font-display text-xl font-bold text-slate-800">Artikel tidak ditemukan</p>
            <p class="mt-1 text-sm text-slate-500">Coba kata kunci atau kategori lain.</p>
            <a href="{{ route('news.index') }}" class="mt-4 inline-block rounded-full bg-blue-600 px-5 py-2 text-xs font-bold text-white">Reset Pencarian</a>
        </div>
    @endif
</section>
@endsection
