@extends('admin.layout')

@section('title', ($event->exists ? 'Edit Agenda' : 'Tambah Agenda') . ' — Admin PEKA')
@section('page_title', $event->exists ? 'Edit Agenda Kegiatan' : 'Buat Agenda Kegiatan Baru')

@section('content')
<div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
    <form action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" method="POST" class="space-y-4">
        @csrf
        @if($event->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Judul Kegiatan *</label>
            <input type="text" name="title" value="{{ old('title', $event->title) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Agenda *</label>
                <select name="event_type" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                    @foreach(\App\Models\Event::TYPES as $type)
                        <option value="{{ $type }}" @selected(old('event_type', $event->event_type) === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Program Terkait</label>
                <select name="program_id" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                    <option value="">Umum</option>
                    @foreach($programs as $prog)
                        <option value="{{ $prog->id }}" @selected((string) old('program_id', $event->program_id) === (string) $prog->id)>{{ $prog->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kuota Peserta</label>
                <input type="number" name="quota" value="{{ old('quota', $event->quota) }}" min="1" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal &amp; Jam *</label>
                <input type="datetime-local" name="event_date" value="{{ old('event_date', $event->event_date?->format('Y-m-d\TH:i')) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi / Link Online *</label>
                <input type="text" name="location" value="{{ old('location', $event->location) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Kegiatan *</label>
            <textarea name="description" rows="4" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old('description', $event->description) }}</textarea>
        </div>

        <label class="flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $event->is_published ?? true)) class="h-4 w-4 accent-blue-600">
            <span>Publikasikan agenda ini</span>
        </label>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.events.index') }}" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600">Batal</a>
            <button type="submit" class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-bold text-white cursor-pointer">Simpan Agenda</button>
        </div>
    </form>
</div>
@endsection
