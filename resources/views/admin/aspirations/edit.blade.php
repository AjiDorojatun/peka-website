@extends('admin.layout')

@section('title', 'Tindak Lanjuti Aspirasi — Admin PEKA')
@section('page_title', 'Tindak Lanjuti Aspirasi Ruang PEKA')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between text-xs text-slate-500">
            <span>{{ $aspiration->sender_name }} ({{ $aspiration->business_name ?: $aspiration->business_type }}) • {{ $aspiration->city }}</span>
            <span>WA: {{ $aspiration->contact_whatsapp ?: '-' }}</span>
        </div>
        <h2 class="mt-2 font-display text-xl font-bold text-[#071330]">{{ $aspiration->title }}</h2>
        <p class="mt-3 text-sm leading-relaxed text-slate-700">{{ $aspiration->message }}</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <form action="{{ route('admin.aspirations.update', $aspiration) }}" method="POST" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Status Tindak Lanjut *</label>
                <select name="status" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm">
                    @foreach(\App\Models\Aspiration::STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected(old('status', $aspiration->status) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggapan Resmi Tim PEKA</label>
                <textarea name="admin_response" rows="4" placeholder="Tuliskan langkah aksi atau jawaban resmi untuk pengirim..." class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old('admin_response', $aspiration->admin_response) }}</textarea>
            </div>

            <label class="flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_public" value="1" @checked(old('is_public', $aspiration->is_public)) class="h-4 w-4 accent-blue-600">
                <span>Tampilkan di papan publik Ruang PEKA</span>
            </label>

            <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
                <a href="{{ route('admin.aspirations.index') }}" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600">Batal</a>
                <button type="submit" class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-bold text-white cursor-pointer">Simpan Tanggapan</button>
            </div>
        </form>
    </div>
</div>
@endsection
