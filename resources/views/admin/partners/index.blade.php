@extends('admin.layout')

@section('title', 'Kelola Mitra UMKM — Admin PEKA')
@section('page_title', 'Direktori Mitra UMKM & Pengusaha Lokal')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <form action="{{ route('admin.partners.index') }}" method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari usaha, owner, kota..." class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm">
        <select name="status" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            @foreach(\App\Models\UmkmPartner::STATUSES as $k => $lbl)
                <option value="{{ $k }}" @selected(request('status') === $k)>{{ $lbl }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white cursor-pointer">Filter</button>
    </form>
    <a href="{{ route('admin.partners.create') }}" class="rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-bold text-white hover:bg-blue-700">+ Tambah Mitra</a>
</div>

<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-5 py-3.5">Usaha</th>
                <th class="px-5 py-3.5">Sektor &amp; Skala</th>
                <th class="px-5 py-3.5">Program</th>
                <th class="px-5 py-3.5">Status</th>
                <th class="px-5 py-3.5 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($partners as $partner)
                <tr>
                    <td class="px-5 py-4">
                        <p class="font-bold text-[#071330]">{{ $partner->business_name }}</p>
                        <p class="text-xs text-slate-500">{{ $partner->owner_name }} • {{ $partner->city }} • {{ $partner->whatsapp }}</p>
                    </td>
                    <td class="px-5 py-4 text-xs">
                        <p class="font-bold text-slate-800">{{ $partner->sector }}</p>
                        <p class="text-slate-500">{{ $partner->business_scale }}</p>
                    </td>
                    <td class="px-5 py-4 text-xs font-semibold text-blue-600">{{ $partner->program?->name ?? '-' }}</td>
                    <td class="px-5 py-4">
                        @php
                            $stColor = match($partner->status) {
                                'featured' => 'bg-amber-100 text-amber-900',
                                'verified' => 'bg-emerald-100 text-emerald-800',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $stColor }}">{{ \App\Models\UmkmPartner::STATUSES[$partner->status] ?? $partner->status }}</span>
                    </td>
                    <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                        <a href="{{ route('admin.partners.edit', $partner) }}" class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-700">Edit / Verifikasi</a>
                        <form action="{{ route('admin.partners.destroy', $partner) }}" method="POST" class="inline" onsubmit="return confirm('Hapus mitra ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 cursor-pointer">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada data mitra UMKM.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $partners->links() }}
@endsection
