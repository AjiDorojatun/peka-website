@extends('layouts.app')

@section('title', 'Direktori UMKM & Agenda Gerakan — PEKA')

@section('content')
<section class="bg-[#071330] py-14 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <span class="inline-block rounded-full bg-amber-400 px-3.5 py-1 text-xs font-extrabold text-slate-950">PEKA MARKET &amp; CONNECT</span>
            <h1 class="mt-3 font-display text-3xl font-bold sm:text-5xl">Direktori Mitra UMKM &amp; Agenda</h1>
            <p class="mt-2 max-w-2xl text-sm sm:text-base text-slate-300">Temukan mitra produk lokal, perintis usaha, dan pengusaha komersial terkurasi dalam jaringan ekonomi kerakyatan PEKA.</p>
        </div>
        <button type="button" data-open-umkm-modal class="shrink-0 rounded-full bg-amber-400 px-6 py-3 text-sm font-extrabold text-slate-950 hover:bg-amber-300 transition cursor-pointer">
            + Daftarkan Usahamu
        </button>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 space-y-12">
    @if(session('partner_success'))
        <div class="rounded-2xl border border-blue-200 bg-blue-50 px-5 py-4 text-sm font-bold text-blue-900">
            🚀 {{ session('partner_success') }}
        </div>
    @endif

    <!-- Filter Bar -->
    <form action="{{ route('umkm.directory') }}" method="GET" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-5">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama usaha atau kota..." class="sm:col-span-2 rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm">
        <select name="sector" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
            <option value="">Semua Sektor</option>
            @foreach(\App\Models\UmkmPartner::SECTORS as $sector)
                <option value="{{ $sector }}" @selected(request('sector') === $sector)>{{ $sector }}</option>
            @endforeach
        </select>
        <select name="program_id" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
            <option value="">Semua Program</option>
            @foreach($programs as $prog)
                <option value="{{ $prog->id }}" @selected((string) request('program_id') === (string) $prog->id)>{{ $prog->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-blue-700 cursor-pointer">Cari Mitra</button>
    </form>

    <!-- Partners Grid -->
    <div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($partners as $partner)
                <div class="flex flex-col justify-between rounded-3xl border border-slate-200 bg-white p-6 shadow-sm hover:border-blue-300 transition">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-full bg-blue-50 px-3 py-1 text-[11px] font-bold text-blue-700">{{ $partner->sector }}</span>
                            @if($partner->status === 'featured')
                                <span class="rounded-full bg-amber-400 px-2.5 py-0.5 text-[10px] font-extrabold text-slate-950">UNGGULAN</span>
                            @endif
                        </div>
                        <h2 class="mt-3 font-display text-xl font-bold text-[#071330]">{{ $partner->business_name }}</h2>
                        <p class="text-xs font-semibold text-slate-500">{{ $partner->owner_name }} • {{ $partner->business_scale }}</p>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $partner->description }}</p>
                    </div>
                    <div class="mt-5 border-t border-slate-100 pt-4 text-xs space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">📍 {{ $partner->city }}</span>
                            <span class="font-bold text-blue-600">{{ $partner->program?->name ?? 'Ekosistem PEKA' }}</span>
                        </div>
                        @if($partner->instagram_or_web)
                            <p class="font-semibold text-slate-700">🌐 {{ $partner->instagram_or_web }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <div class="sm:col-span-3 rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                    Belum ada mitra UMKM sesuai pencarianmu.
                </div>
            @endforelse
        </div>
        <div class="mt-8">{{ $partners->links() }}</div>
    </div>

    <!-- Agenda Section -->
    <div class="pt-6 border-t border-slate-200">
        <h2 class="font-display text-2xl font-bold text-[#071330] mb-6">Agenda &amp; Pelatihan Gerakan PEKA</h2>
        <div class="grid gap-5 md:grid-cols-3">
            @foreach($events as $event)
                <div class="rounded-3xl bg-[#071330] p-6 text-white flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-xs font-bold">
                            <span class="text-sky-300">{{ $event->event_type }}</span>
                            <span class="text-amber-300">{{ $event->event_date->translatedFormat('d M Y, H:i') }} WIB</span>
                        </div>
                        <h3 class="mt-3 font-display text-lg font-bold">{{ $event->title }}</h3>
                        <p class="mt-2 text-xs leading-relaxed text-slate-300">{{ $event->description }}</p>
                    </div>
                    <div class="mt-5 border-t border-white/10 pt-3 flex items-center justify-between text-xs">
                        <span class="text-slate-300">📍 {{ $event->location }}</span>
                        @if($event->quota)
                            <span class="rounded-full bg-white/10 px-2.5 py-0.5 font-bold text-amber-300">Kuota {{ $event->quota }}</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
