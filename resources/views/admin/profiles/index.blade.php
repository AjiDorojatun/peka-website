@extends('admin.layout')

@section('title', 'Profil & Konten Partai — Admin PEKA')
@section('page_title', 'Profil Resmi, Visi, Misi & Konten Partai')

@section('content')
<p class="text-sm text-slate-600">Edit seluruh teks informasi resmi PEKA (Who Are We, Ideology, Vision, Mission, Focus, Closing CTA, Ruang PEKA) secara dinamis.</p>

<div class="grid gap-4 md:grid-cols-2">
    @foreach($profiles as $profile)
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <span class="rounded-full bg-blue-50 px-3 py-1 text-[11px] font-extrabold text-blue-700">{{ $profile->eyebrow ?? $profile->key }}</span>
                    <span class="text-xs font-mono text-slate-400">{{ $profile->key }}</span>
                </div>
                <h2 class="mt-3 font-display text-lg font-bold text-[#071330]">{{ $profile->title }}</h2>
                <p class="mt-2 text-xs leading-relaxed text-slate-600 line-clamp-3">{{ $profile->content }}</p>
            </div>
            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs font-bold {{ $profile->is_active ? 'text-emerald-600' : 'text-slate-400' }}">
                    {{ $profile->is_active ? '● Tampil di Beranda' : '○ Disembunyikan' }}
                </span>
                <a href="{{ route('admin.profiles.edit', $profile) }}" class="rounded-lg bg-[#071330] px-4 py-1.5 text-xs font-bold text-white hover:bg-blue-600">Edit Konten</a>
            </div>
        </div>
    @endforeach
</div>
@endsection
