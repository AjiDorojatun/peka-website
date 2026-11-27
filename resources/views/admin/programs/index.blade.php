@extends('admin.layout')

@section('title', 'Program Gerakan PEKA — Admin')
@section('page_title', 'Program Gerakan PEKA (Our Movement)')

@section('content')
<div class="flex justify-between items-center">
    <p class="text-sm text-slate-600">Kelola 4 pilar gerakan PEKA atau tambah program inisiatif baru.</p>
    <a href="{{ route('admin.programs.create') }}" class="rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-bold text-white hover:bg-blue-700">+ Tambah Program</a>
</div>

<div class="grid gap-5 md:grid-cols-2">
    @foreach($programs as $program)
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">{{ $program->badge ?? 'Program' }}</span>
                    <span class="text-xs font-bold {{ $program->is_active ? 'text-emerald-600' : 'text-slate-400' }}">
                        {{ $program->is_active ? '● Aktif' : '○ Nonaktif' }} • Urutan #{{ $program->sort_order }}
                    </span>
                </div>
                <h2 class="mt-3 font-display text-xl font-bold text-[#071330]">{{ $program->name }}</h2>
                <p class="text-xs font-bold text-blue-600">{{ $program->tagline }}</p>
                <p class="mt-2 text-sm text-slate-600">{{ $program->description }}</p>
            </div>

            <div class="mt-5 flex items-center justify-end gap-2 border-t border-slate-100 pt-4">
                <a href="{{ route('admin.programs.edit', $program) }}" class="rounded-lg bg-slate-100 px-3.5 py-1.5 text-xs font-bold text-slate-700 hover:bg-blue-100 hover:text-blue-700">Edit</a>
                <form action="{{ route('admin.programs.destroy', $program) }}" method="POST" onsubmit="return confirm('Hapus program ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="rounded-lg bg-rose-50 px-3.5 py-1.5 text-xs font-bold text-rose-700 cursor-pointer">Hapus</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
