@extends('layouts.app')

@section('title', 'Ruang PEKA — Dari Aspirasi, Menjadi Aksi')

@section('content')
<section class="bg-[#071330] py-14 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div>
                <span class="inline-block rounded-full bg-amber-400 px-3.5 py-1 text-xs font-extrabold text-slate-950">RUANG PEKA</span>
                <h1 class="mt-3 font-display text-3xl font-bold sm:text-5xl">Dari Aspirasi, Menjadi Aksi.</h1>
                <p class="mt-2 max-w-2xl text-sm sm:text-base text-slate-300">
                    Kanal partisipasi terbuka bagi pelaku UMKM, pengusaha komersial, dan perintis usaha untuk menyampaikan usulan, kendala, dan peluang kolaborasi.
                </p>
            </div>
            <div class="flex gap-3">
                <div class="rounded-2xl bg-white/10 px-4 py-3 text-center">
                    <p class="font-display text-2xl font-bold text-amber-300">{{ $statusCounts['total'] }}</p>
                    <p class="text-[11px] text-slate-300">Total Suara</p>
                </div>
                <div class="rounded-2xl bg-white/10 px-4 py-3 text-center">
                    <p class="font-display text-2xl font-bold text-sky-300">{{ $statusCounts['dalam_aksi'] }}</p>
                    <p class="text-[11px] text-slate-300">Dalam Aksi</p>
                </div>
                <div class="rounded-2xl bg-white/10 px-4 py-3 text-center">
                    <p class="font-display text-2xl font-bold text-emerald-300">{{ $statusCounts['selesai'] }}</p>
                    <p class="text-[11px] text-slate-300">Terealisasi</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    @if(session('aspiration_success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-900">
            ✅ {{ session('aspiration_success') }}
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-12">
        <!-- Form Kirim Aspirasi -->
        <div class="lg:col-span-4">
            <div class="sticky top-24 rounded-3xl border border-blue-200 bg-white p-6 shadow-sm">
                <h2 class="font-display text-xl font-bold text-[#071330]">Tulis Aspirasimu</h2>
                <p class="mt-1 text-xs text-slate-500">Suara yang masuk dapat didukung oleh pengunjung lain dan ditanggapi langsung oleh tim PEKA.</p>

                <form action="{{ route('aspirations.store') }}" method="POST" class="mt-5 space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap *</label>
                        <input type="text" name="sender_name" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Usaha</label>
                            <input type="text" name="business_name" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kota *</label>
                            <input type="text" name="city" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
                        </div>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Profil Pengirim *</label>
                            <select name="business_type" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                                @foreach(\App\Models\Aspiration::BUSINESS_TYPES as $type)
                                    <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Topik *</label>
                            <select name="category" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                                @foreach(\App\Models\Aspiration::CATEGORIES as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">No. WhatsApp (Privat)</label>
                        <input type="text" name="contact_whatsapp" placeholder="08xxxxxxxxxx" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Judul Aspirasi *</label>
                        <input type="text" name="title" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Detail Aspirasi / Usulan Aksi *</label>
                        <textarea name="message" rows="4" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm"></textarea>
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-blue-600 py-3 text-sm font-extrabold text-white hover:bg-blue-700 transition cursor-pointer">
                        Kirim ke Ruang PEKA
                    </button>
                </form>
            </div>
        </div>

        <!-- Filter & List Aspirasi -->
        <div class="lg:col-span-8 space-y-6">
            <form action="{{ route('ruang-peka') }}" method="GET" class="flex flex-wrap gap-2.5 rounded-2xl border border-slate-200 bg-white p-4">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari aspirasi atau kota..." class="flex-1 min-w-[180px] rounded-xl border border-slate-200 px-3.5 py-2 text-sm">
                <select name="category" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                    <option value="">Semua Topik</option>
                    @foreach(\App\Models\Aspiration::CATEGORIES as $cat)
                        <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Aspiration::STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-xl bg-[#071330] px-4 py-2 text-xs font-bold text-white hover:bg-blue-700 cursor-pointer">Filter</button>
            </form>

            <div class="grid gap-4 sm:grid-cols-2">
                @forelse($aspirations as $asp)
                    @php
                        $statusColors = [
                            'baru' => 'bg-slate-100 text-slate-700',
                            'ditinjau' => 'bg-sky-100 text-sky-800',
                            'dalam_aksi' => 'bg-amber-100 text-amber-900',
                            'selesai' => 'bg-emerald-100 text-emerald-800',
                        ];
                        $isUpvoted = in_array($asp->id, session('upvoted_aspirations', []), true);
                    @endphp
                    <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div>
                            <div class="flex items-center justify-between gap-2 text-[11px]">
                                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 font-bold text-blue-700">{{ $asp->category }}</span>
                                <span class="rounded-full px-2.5 py-0.5 font-bold {{ $statusColors[$asp->status] ?? 'bg-slate-100' }}">
                                    {{ \App\Models\Aspiration::STATUSES[$asp->status] ?? $asp->status }}
                                </span>
                            </div>
                            <h3 class="mt-3 font-display text-lg font-bold text-[#071330] leading-snug">{{ $asp->title }}</h3>
                            <p class="mt-2 text-xs leading-relaxed text-slate-600">{{ $asp->message }}</p>

                            @if($asp->admin_response)
                                <div class="mt-3 rounded-xl border border-blue-100 bg-blue-50 p-3 text-xs text-blue-900">
                                    <p class="font-extrabold">Tanggapan Tim PEKA:</p>
                                    <p class="mt-0.5">{{ $asp->admin_response }}</p>
                                </div>
                            @endif
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
                            <div class="text-[11px] text-slate-500">
                                <p class="font-bold text-slate-800">{{ $asp->sender_name }} @if($asp->business_name)({{ $asp->business_name }})@endif</p>
                                <p>{{ $asp->business_type }} • {{ $asp->city }}</p>
                            </div>
                            <button type="button" data-upvote-url="{{ route('aspirations.upvote', $asp) }}" class="inline-flex items-center gap-1 rounded-full px-3 py-1.5 text-xs transition cursor-pointer {{ $isUpvoted ? 'bg-amber-400 text-slate-950 font-bold' : 'bg-slate-100 text-slate-700 hover:bg-amber-200 font-semibold' }}">
                                <span>▲ Dukung</span>
                                <span data-upvote-count>{{ $asp->upvotes }}</span>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="sm:col-span-2 rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                        Belum ada aspirasi yang sesuai filter.
                    </div>
                @endforelse
            </div>

            <div>
                {{ $aspirations->links() }}
            </div>
        </div>
    </div>
</section>
@endsection
