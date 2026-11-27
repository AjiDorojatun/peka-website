@extends('admin.layout')

@section('title', ($partner->exists ? 'Edit Mitra UMKM' : 'Tambah Mitra UMKM') . ' — Admin PEKA')
@section('page_title', $partner->exists ? 'Edit / Verifikasi Mitra UMKM' : 'Tambah Mitra UMKM')

@section('content')
<div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
    <form action="{{ $partner->exists ? route('admin.partners.update', $partner) : route('admin.partners.store') }}" method="POST" class="space-y-4">
        @csrf
        @if($partner->exists) @method('PUT') @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Usaha *</label>
                <input type="text" name="business_name" value="{{ old('business_name', $partner->business_name) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Pemilik *</label>
                <input type="text" name="owner_name" value="{{ old('owner_name', $partner->owner_name) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Skala Usaha *</label>
                <select name="business_scale" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                    @foreach(\App\Models\UmkmPartner::SCALES as $scale)
                        <option value="{{ $scale }}" @selected(old('business_scale', $partner->business_scale) === $scale)>{{ $scale }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Sektor *</label>
                <select name="sector" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                    @foreach(\App\Models\UmkmPartner::SECTORS as $sector)
                        <option value="{{ $sector }}" @selected(old('sector', $partner->sector) === $sector)>{{ $sector }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Program PEKA</label>
                <select name="program_id" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                    <option value="">Umum</option>
                    @foreach($programs as $prog)
                        <option value="{{ $prog->id }}" @selected((string) old('program_id', $partner->program_id) === (string) $prog->id)>{{ $prog->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kota *</label>
                <input type="text" name="city" value="{{ old('city', $partner->city) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">WhatsApp *</label>
                <input type="text" name="whatsapp" value="{{ old('whatsapp', $partner->whatsapp) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Status Verifikasi *</label>
                <select name="status" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                    @foreach(\App\Models\UmkmPartner::STATUSES as $k => $lbl)
                        <option value="{{ $k }}" @selected(old('status', $partner->status) === $k)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Instagram / Website</label>
            <input type="text" name="instagram_or_web" value="{{ old('instagram_or_web', $partner->instagram_or_web) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Usaha *</label>
            <textarea name="description" rows="3" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old('description', $partner->description) }}</textarea>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.partners.index') }}" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600">Batal</a>
            <button type="submit" class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-bold text-white cursor-pointer">Simpan Mitra</button>
        </div>
    </form>
</div>
@endsection
