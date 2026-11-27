@extends('admin.layout')

@section('title', 'Moderasi Ruang PEKA — Admin')
@section('page_title', 'Ruang PEKA — Aspirasi & Tindak Lanjut')

@section('content')
<form action="{{ route('admin.aspirations.index') }}" method="GET" class="flex flex-wrap gap-2">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari pengirim, judul, kota..." class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm">
    <select name="status" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
        <option value="">Semua Status</option>
        @foreach(\App\Models\Aspiration::STATUSES as $key => $label)
            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <select name="category" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
        <option value="">Semua Topik</option>
        @foreach(\App\Models\Aspiration::CATEGORIES as $cat)
            <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
        @endforeach
    </select>
    <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white cursor-pointer">Filter</button>
</form>

<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-5 py-3.5">Aspirasi</th>
                <th class="px-5 py-3.5">Pengirim</th>
                <th class="px-5 py-3.5">Topik</th>
                <th class="px-5 py-3.5">Status</th>
                <th class="px-5 py-3.5">Dukungan</th>
                <th class="px-5 py-3.5 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($aspirations as $asp)
                <tr>
                    <td class="px-5 py-4">
                        <p class="font-bold text-[#071330]">{{ $asp->title }}</p>
                        <p class="text-xs text-slate-500 line-clamp-1">{{ $asp->message }}</p>
                    </td>
                    <td class="px-5 py-4 text-xs">
                        <p class="font-bold text-slate-800">{{ $asp->sender_name }}</p>
                        <p class="text-slate-500">{{ $asp->business_type }} • {{ $asp->city }}</p>
                    </td>
                    <td class="px-5 py-4"><span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-bold text-blue-700">{{ $asp->category }}</span></td>
                    <td class="px-5 py-4 text-xs font-bold">{{ \App\Models\Aspiration::STATUSES[$asp->status] ?? $asp->status }}</td>
                    <td class="px-5 py-4 text-xs font-bold text-amber-600">▲ {{ $asp->upvotes }}</td>
                    <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                        <a href="{{ route('admin.aspirations.edit', $asp) }}" class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700">Tanggapi</a>
                        <form action="{{ route('admin.aspirations.destroy', $asp) }}" method="POST" class="inline" onsubmit="return confirm('Hapus aspirasi ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 cursor-pointer">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada aspirasi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $aspirations->links() }}
@endsection
