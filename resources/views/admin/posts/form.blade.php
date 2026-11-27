@extends('admin.layout')

@section('title', ($post->exists ? 'Edit Berita' : 'Tambah Berita') . ' — Admin PEKA')
@section('page_title', $post->exists ? 'Edit Berita' : 'Tulis Berita Baru')

@section('content')
<div class="max-w-4xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
    <form action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @if($post->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Judul Berita / Artikel *</label>
            <input type="text" name="title" value="{{ old('title', $post->title) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori *</label>
                <select name="category" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm">
                    @foreach(\App\Models\Post::CATEGORIES as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $post->category) === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Status *</label>
                <select name="status" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm">
                    <option value="published" @selected(old('status', $post->status) === 'published')>Published</option>
                    <option value="draft" @selected(old('status', $post->status) === 'draft')>Draft</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Publikasi</label>
                <input type="datetime-local" name="published_at" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan (Excerpt) *</label>
            <textarea name="excerpt" rows="2" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old('excerpt', $post->excerpt) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Isi Artikel Lengkap *</label>
            <textarea name="content" rows="10" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old('content', $post->content) }}</textarea>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 items-center">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Gambar Cover (opsional, max 2MB)</label>
                <input type="file" name="cover_image" accept="image/*" class="w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:font-bold file:text-blue-700">
                @if($post->cover_image)
                    <img src="{{ asset('storage/' . $post->cover_image) }}" alt="Cover" class="mt-2 h-20 rounded-xl object-cover">
                @endif
            </div>
            <label class="flex items-center gap-2.5 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $post->is_featured)) class="h-4 w-4 accent-blue-600">
                <span>Jadikan Berita Utama (Featured) di Beranda</span>
            </label>
        </div>

        <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
            <a href="{{ route('admin.posts.index') }}" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100">Batal</a>
            <button type="submit" class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-bold text-white hover:bg-blue-700 cursor-pointer">Simpan Berita</button>
        </div>
    </form>
</div>
@endsection
