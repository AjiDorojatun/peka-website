<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin — PEKA (Partai Ekonomi Kerakyatan)</title>
    <link rel="icon" type="image/png" href="{{ asset('images/peka-mark.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#071330] peka-grid-bg flex items-center justify-center p-4">
    <div class="w-full max-w-md rounded-[2rem] bg-white p-8 shadow-2xl border border-slate-100">
        <div class="text-center">
            <img src="{{ asset('images/peka-logo.png') }}" alt="Logo PEKA" class="mx-auto h-16 w-auto object-contain">
            <h1 class="mt-4 font-display text-2xl font-bold text-[#071330]">Panel Admin PEKA</h1>
            <p class="mt-1 text-xs font-semibold text-blue-600">Kelola Berita, Profil Partai, Program &amp; Ruang PEKA</p>
        </div>

        @if(session('status'))
            <div class="mt-5 rounded-xl bg-blue-50 px-4 py-3 text-xs font-semibold text-blue-800">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="mt-5 rounded-xl bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Email Admin</label>
                <input type="email" name="email" value="{{ old('email', 'admin@peka.or.id') }}" required autofocus class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
            </div>
            <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded accent-blue-600">
                <span>Ingat sesi login saya</span>
            </label>
            <button type="submit" class="w-full rounded-xl bg-blue-600 py-3 text-sm font-extrabold text-white shadow-lg shadow-blue-600/25 hover:bg-blue-700 transition cursor-pointer">
                Masuk Dashboard →
            </button>
        </form>

        <div class="mt-6 rounded-2xl bg-slate-50 border border-slate-200 p-3.5 text-[11px] text-slate-600">
            <p class="font-bold text-slate-800">Akun Demo Default:</p>
            <p>Email: <code class="font-mono text-blue-700">admin@peka.or.id</code> • Sandi: <code class="font-mono text-blue-700">peka2026</code></p>
        </div>

        <div class="mt-4 text-center">
            <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-500 hover:text-blue-600">← Kembali ke Beranda Publik</a>
        </div>
    </div>
</body>
</html>
