@extends('admin.layout')

@section('title', 'Dashboard Admin — PEKA')
@section('page_title', 'Ringkasan Ekosistem PEKA')

@section('content')
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
    <div class="rounded-2xl bg-white p-5 border border-slate-200 shadow-sm">
        <p class="text-xs font-bold text-slate-500">Berita Terbit</p>
        <p class="mt-2 font-display text-3xl font-bold text-[#071330]">{{ $stats['posts_published'] }} <span class="text-xs font-medium text-slate-400">/ {{ $stats['posts_total'] }}</span></p>
        <p class="mt-1 text-[11px] text-blue-600 font-semibold">{{ number_format($stats['posts_views']) }} total pembaca</p>
    </div>
    <div class="rounded-2xl bg-white p-5 border border-slate-200 shadow-sm">
        <p class="text-xs font-bold text-slate-500">Aspirasi Ruang PEKA</p>
        <p class="mt-2 font-display text-3xl font-bold text-[#071330]">{{ $stats['aspirations_total'] }}</p>
        <p class="mt-1 text-[11px] text-amber-600 font-bold">{{ $stats['aspirations_new'] }} baru masuk</p>
    </div>
    <div class="rounded-2xl bg-white p-5 border border-slate-200 shadow-sm">
        <p class="text-xs font-bold text-slate-500">Mitra UMKM</p>
        <p class="mt-2 font-display text-3xl font-bold text-[#071330]">{{ $stats['partners_total'] }}</p>
        <p class="mt-1 text-[11px] text-amber-600 font-bold">{{ $stats['partners_pending'] }} menunggu verifikasi</p>
    </div>
    <div class="rounded-2xl bg-white p-5 border border-slate-200 shadow-sm">
        <p class="text-xs font-bold text-slate-500">Program Gerakan</p>
        <p class="mt-2 font-display text-3xl font-bold text-[#071330]">{{ $stats['programs_active'] }}</p>
        <p class="mt-1 text-[11px] text-emerald-600 font-semibold">Aktif tampil publik</p>
    </div>
    <div class="rounded-2xl bg-white p-5 border border-slate-200 shadow-sm">
        <p class="text-xs font-bold text-slate-500">Agenda &amp; Bagian Profil</p>
        <p class="mt-2 font-display text-3xl font-bold text-[#071330]">{{ $stats['events_total'] }}</p>
        <p class="mt-1 text-[11px] text-slate-500 font-semibold">{{ $stats['profiles_total'] }} blok profil editable</p>
    </div>
</div>

<!-- Quick Actions -->
<div class="flex flex-wrap gap-3">
    <a href="{{ route('admin.posts.create') }}" class="rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-bold text-white hover:bg-blue-700">+ Tulis Berita Baru</a>
    <a href="{{ route('admin.events.create') }}" class="rounded-xl bg-[#071330] px-4 py-2.5 text-xs font-bold text-white hover:bg-blue-900">+ Buat Agenda UMKM</a>
    <a href="{{ route('admin.profiles.index') }}" class="rounded-xl bg-amber-400 px-4 py-2.5 text-xs font-extrabold text-slate-950 hover:bg-amber-300">Edit Visi, Misi &amp; Profil Partai</a>
</div>

<div class="grid gap-6 lg:grid-cols-2">
    <!-- Recent Aspirations -->
    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-display text-lg font-bold text-[#071330]">Aspirasi Ruang PEKA Terbaru</h2>
            <a href="{{ route('admin.aspirations.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Kelola Semua →</a>
        </div>
        <div class="space-y-3">
            @foreach($recentAspirations as $asp)
                <div class="flex items-start justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50 p-3.5">
                    <div>
                        <p class="text-sm font-bold text-[#071330]">{{ $asp->title }}</p>
                        <p class="text-xs text-slate-500">{{ $asp->sender_name }} • {{ $asp->city }} • <span class="font-semibold text-blue-600">{{ $asp->category }}</span></p>
                    </div>
                    <a href="{{ route('admin.aspirations.edit', $asp) }}" class="shrink-0 rounded-lg bg-white border border-slate-200 px-3 py-1 text-xs font-bold text-slate-700 hover:border-blue-400">Tindak Lanjuti</a>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Pending UMKM Partners & Recent Posts -->
    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-display text-lg font-bold text-[#071330]">Antrean Verifikasi Mitra UMKM</h2>
            <a href="{{ route('admin.partners.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Kelola Mitra →</a>
        </div>
        @if($pendingPartners->count())
            <div class="space-y-3">
                @foreach($pendingPartners as $partner)
                    <div class="flex items-center justify-between gap-3 rounded-xl border border-amber-200 bg-amber-50/70 p-3.5">
                        <div>
                            <p class="text-sm font-bold text-[#071330]">{{ $partner->business_name }}</p>
                            <p class="text-xs text-slate-600">{{ $partner->owner_name }} • {{ $partner->sector }} • {{ $partner->city }}</p>
                        </div>
                        <a href="{{ route('admin.partners.edit', $partner) }}" class="shrink-0 rounded-lg bg-amber-400 px-3 py-1 text-xs font-extrabold text-slate-950">Verifikasi</a>
                    </div>
                @endforeach
            </div>
        @else
            <p class="rounded-xl bg-slate-50 p-4 text-xs text-slate-500">Semua pendaftaran mitra UMKM sudah diverifikasi. Bagus!</p>
        @endif

        <h3 class="mt-6 mb-3 font-display text-sm font-bold text-slate-700">Artikel Terbaru</h3>
        <div class="space-y-2">
            @foreach($recentPosts as $post)
                <div class="flex items-center justify-between text-xs border-b border-slate-100 pb-2">
                    <span class="truncate font-semibold text-slate-800 pr-3">{{ $post->title }}</span>
                    <span class="shrink-0 rounded-full px-2 py-0.5 font-bold {{ $post->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $post->status }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
