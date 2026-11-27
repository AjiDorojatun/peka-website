@extends('admin.layout')

@section('title', 'Edit Konten Profil — Admin PEKA')
@section('page_title', 'Edit Blok Profil: ' . $siteProfile->title)

@section('content')
@php
    $itemsText = '';
    if (is_array($siteProfile->items)) {
        $itemsText = collect($siteProfile->items)->map(function ($item) {
            if (is_array($item)) {
                return ($item['label'] ?? 'Info') . ': ' . ($item['value'] ?? '');
            }
            return (string) $item;
        })->implode("\n");
    }
@endphp
<div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
    <form action="{{ route('admin.profiles.update', $siteProfile) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Eyebrow / Label Atas</label>
                <input type="text" name="eyebrow" value="{{ old('eyebrow', $siteProfile->eyebrow) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Subjudul (opsional)</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $siteProfile->subtitle) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Judul Utama *</label>
            <input type="text" name="title" value="{{ old('title', $siteProfile->title) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Konten / Paragraf Utama *</label>
            <textarea name="content" rows="5" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old('content', $siteProfile->content) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Poin-Poin / Daftar (1 baris per poin)</label>
            <textarea name="items_text" rows="5" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old('items_text', $itemsText) }}</textarea>
        </div>

        <label class="flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $siteProfile->is_active)) class="h-4 w-4 accent-blue-600">
            <span>Aktifkan bagian ini di website publik</span>
        </label>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.profiles.index') }}" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600">Batal</a>
            <button type="submit" class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-bold text-white cursor-pointer">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
