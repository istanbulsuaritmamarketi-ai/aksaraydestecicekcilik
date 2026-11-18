<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Usta Atölye Ekranı (KDS) — Deste Çiçekçilik</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="min-h-screen bg-[#0c1f10] text-white">
    <header class="h-16 px-6 border-b border-white/10 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <img src="{{ asset('images/logo-light.png') }}" alt="Deste Çiçekçilik" class="h-8 w-auto">
            <span class="text-xs font-semibold px-2.5 py-1 rounded-md bg-white/10 text-[#b7e282]">Usta Atölye Ekranı (KDS)</span>
        </div>
        <div class="flex items-center gap-3">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/15 text-xs font-semibold transition">Yönetim Paneli</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-white/10 hover:bg-rose-brand-600 text-xs font-semibold transition cursor-pointer">Çıkış</button>
            </form>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-6 py-16">
        <div class="rounded-2xl border border-white/15 bg-white/5 p-8 text-center space-y-2">
            <h1 class="text-xl font-bold">Usta Atölye Ekranı Hazır (Faz 1 İskeleti)</h1>
            <p class="text-sm text-white/70 max-w-xl mx-auto">
                Rol koruması ve tam ekran atölye kabuğu çalışıyor. Canlı sipariş sırası, yeni sipariş zili, Türkçe sesli anons ve mobil fotoğraf onay akışı Faz 6 aşamasında bu ekrana bağlanacaktır.
            </p>
        </div>
    </main>
</body>
</html>
