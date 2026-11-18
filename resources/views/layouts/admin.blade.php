<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Yönetim Paneli — Deste Çiçekçilik')</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v={{ @filemtime(public_path('favicon.ico')) ?: 1 }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="min-h-screen bg-[#f4f6f4] text-[#18201a]" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        {{-- Sol Yan Menü --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-brand-900 text-white flex flex-col transition-transform duration-200 shrink-0"
        >
            <div class="h-16 px-5 flex items-center justify-between border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                    <img
                        src="{{ asset('images/logo-light.png') }}?v={{ @filemtime(public_path('images/logo-light.png')) ?: 1 }}"
                        alt="Deste Çiçekçilik"
                        class="h-8 w-auto object-contain"
                    >
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden text-white/70 hover:text-white">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="px-4 py-3 border-b border-white/10">
                <a href="{{ route('home') }}" target="_blank" class="w-full h-9 px-3 rounded-lg bg-white/10 hover:bg-white/15 text-xs font-semibold text-white flex items-center justify-between transition">
                    <span>Canlı Mağazayı Aç</span>
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14 21 3"/></svg>
                </a>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto admin-scroll text-[13px]">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-brand-600 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                    <span>Genel Bakış</span>
                </a>

                <a href="{{ route('craftsman.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-medium text-white/75 hover:bg-white/10 hover:text-white">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path stroke-linecap="round" d="M8 21h8M12 17v4"/></svg>
                    <span>Usta KDS Ekranı</span>
                </a>

                <div class="pt-4 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-white/40">
                    Sıradaki Fazlar
                </div>
                <div class="px-3 py-1.5 text-xs text-white/45 space-y-1.5">
                    <div>Faz 2: Katalog, Bölge &amp; Ayarlar</div>
                    <div>Faz 5: Sipariş, A4 &amp; Toplu Fiyat</div>
                    <div>Faz 6: Usta KDS &amp; Fotoğraf Onayı</div>
                    <div>Faz 7: AI Not, QR &amp; Buket</div>
                </div>
            </nav>

            <div class="p-3 border-t border-white/10">
                <div class="flex items-center justify-between gap-2 px-2 py-1.5">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-white/55 truncate">{{ auth()->user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Çıkış Yap" class="p-2 rounded-lg text-white/70 hover:text-white hover:bg-white/10 cursor-pointer">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Sağ Ana İçerik --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-[#e5e9e4] px-4 sm:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg border border-[#e5e9e4] text-[#18201a]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                    </button>
                    <h1 class="text-base font-bold text-[#18201a] truncate">@yield('page_title', 'Yönetim Paneli')</h1>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-md bg-brand-50 text-brand-600 border border-brand-100">
                    Faz 1 • Çekirdek Hazır
                </span>
            </header>

            <main class="flex-1 p-4 sm:p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
