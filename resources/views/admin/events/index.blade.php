@extends('admin.layout')

@section('title', 'Agenda Kegiatan — Admin PEKA')
@section('page_title', 'Agenda & Pelatihan Gerakan PEKA')

@section('content')
<div class="flex justify-between items-center">
    <p class="text-sm text-slate-600">Kelola jadwal workshop digital, temu bisnis, dan bazar UMKM.</p>
    <a href="{{ route('admin.events.create') }}" class="rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-bold text-white hover:bg-blue-700">+ Tambah Agenda</a>
</div>

<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-5 py-3.5">Kegiatan</th>
                <th class="px-5 py-3.5">Jenis &amp; Program</th>
                <th class="px-5 py-3.5">Waktu &amp; Lokasi</th>
                <th class="px-5 py-3.5">Status</th>
                <th class="px-5 py-3.5 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($events as $event)
                <tr>
                    <td class="px-5 py-4 font-bold text-[#071330]">{{ $event->title }}</td>
                    <td class="px-5 py-4 text-xs">
                        <span class="font-bold text-blue-700">{{ $event->event_type }}</span>
                        <p class="text-slate-500">{{ $event->program?->name ?? 'Umum' }}</p>
                    </td>
                    <td class="px-5 py-4 text-xs text-slate-600">
                        <p class="font-bold">{{ $event->event_date->format('d M Y, H:i') }}</p>
                        <p>{{ $event->location }}</p>
                    </td>
                    <td class="px-5 py-4">
                        <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $event->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                            {{ $event->is_published ? 'Published' : 'Draft' }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                        <a href="{{ route('admin.events.edit', $event) }}" class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-700">Edit</a>
                        <form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="inline" onsubmit="return confirm('Hapus agenda ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 cursor-pointer">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada agenda kegiatan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $events->links() }}
@endsection
