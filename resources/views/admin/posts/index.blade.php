@extends('admin.layout')

@section('title', 'Kelola Berita — Admin PEKA')
@section('page_title', 'Portal Berita & Pusat Informasi')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <form action="{{ route('admin.posts.index') }}" method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul berita..." class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm">
        <select name="status" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            <option value="published" @selected(request('status') === 'published')>Published</option>
            <option value="draft" @selected(request('status') === 'draft')>Draft</option>
        </select>
        <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white cursor-pointer">Filter</button>
    </form>
    <a href="{{ route('admin.posts.create') }}" class="rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-bold text-white shadow hover:bg-blue-700">+ Tambah Berita</a>
</div>

<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-5 py-3.5">Judul</th>
                <th class="px-5 py-3.5">Kategori</th>
                <th class="px-5 py-3.5">Status</th>
                <th class="px-5 py-3.5">Views</th>
                <th class="px-5 py-3.5 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($posts as $post)
                <tr class="hover:bg-slate-50/60">
                    <td class="px-5 py-4">
                        <p class="font-bold text-[#071330]">{{ $post->title }}</p>
                        <p class="text-xs text-slate-500">{{ $post->published_at?->format('d M Y') ?? 'Belum terbit' }} @if($post->is_featured) • <span class="text-amber-600 font-bold">Featured</span> @endif</p>
                    </td>
                    <td class="px-5 py-4"><span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-bold text-blue-700">{{ $post->category }}</span></td>
                    <td class="px-5 py-4">
                        <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $post->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $post->status }}</span>
                    </td>
                    <td class="px-5 py-4 text-xs font-semibold text-slate-600">{{ $post->views_count }}</td>
                    <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                        <a href="{{ route('admin.posts.edit', $post) }}" class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-blue-100 hover:text-blue-700">Edit</a>
                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="inline" onsubmit="return confirm('Hapus berita ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-100 cursor-pointer">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada berita.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $posts->links() }}
@endsection
