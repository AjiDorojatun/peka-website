@extends('admin.layout')

@section('title', ($program->exists ? 'Edit Program' : 'Tambah Program') . ' — Admin PEKA')
@section('page_title', $program->exists ? 'Edit Program Gerakan' : 'Tambah Program Gerakan')

@section('content')
<div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
    <form action="{{ $program->exists ? route('admin.programs.update', $program) : route('admin.programs.store') }}" method="POST" class="space-y-4">
        @csrf
        @if($program->exists) @method('PUT') @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Program *</label>
                <input type="text" name="name" value="{{ old('name', $program->name) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Badge Singkat</label>
                <input type="text" name="badge" value="{{ old('badge', $program->badge) }}" placeholder="cth: Go-Digital" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Tagline Program *</label>
            <input type="text" name="tagline" value="{{ old('tagline', $program->tagline) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi *</label>
            <textarea name="description" rows="4" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old('description', $program->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Manfaat Program (1 poin per baris)</label>
            <textarea name="benefits_text" rows="4" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old('benefits_text', is_array($program->benefits) ? implode("\n", $program->benefits) : '') }}</textarea>
        </div>

        <div class="grid gap-4 sm:grid-cols-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Target Peserta</label>
                <input type="text" name="target_audience" value="{{ old('target_audience', $program->target_audience) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Warna Aksen</label>
                <select name="accent_color" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                    @foreach(['blue' => 'Biru PEKA', 'yellow' => 'Kuning PEKA', 'cyan' => 'Biru Langit', 'indigo' => 'Biru Tua'] as $val => $lbl)
                        <option value="{{ $val }}" @selected(old('accent_color', $program->accent_color) === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Urutan</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $program->sort_order ?? 1) }}" min="0" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
            </div>
        </div>

        <input type="hidden" name="icon" value="{{ old('icon', $program->icon ?? 'sparkles') }}">

        <label class="flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $program->is_active ?? true)) class="h-4 w-4 accent-blue-600">
            <span>Tampilkan di halaman publik</span>
        </label>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.programs.index') }}" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600">Batal</a>
            <button type="submit" class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-bold text-white cursor-pointer">Simpan Program</button>
        </div>
    </form>
</div>
@endsection
