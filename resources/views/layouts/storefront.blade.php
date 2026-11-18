<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#005008">

    <title>@yield('title', ($siteSettings['site_name'] ?? 'Deste Çiçekçilik') . ' — ' . ($siteSettings['site_tagline'] ?? 'Aksaray Aynı Gün Taze Çiçek'))</title>
    <meta name="description" content="@yield('meta_description', 'Aksaray içi aynı gün taze çiçek siparişi, buket, orkide, saksı ve aranjmanlar. Deste Çiçekçilik.')">

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v={{ @filemtime(public_path('favicon.ico')) ?: 1 }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v={{ @filemtime(public_path('favicon-32x32.png')) ?: 1 }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v={{ @filemtime(public_path('favicon-16x16.png')) ?: 1 }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/storefront.css', 'resources/js/storefront.js'])
</head>
<body class="min-h-screen flex flex-col bg-white text-ink">
    {{-- Üst Bilgi Bandı --}}
    <div class="bg-brand-600 text-white text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-9 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4 truncate">
                <span class="inline-flex items-center gap-1.5 font-medium">
                    <svg class="w-3.5 h-3.5 text-leaf-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10a6 6 0 1 1 12 0c0 4.314-6 10-6 10Z"/><circle cx="12" cy="11" r="2"/></svg>
                    <span>{{ $siteSettings['city'] ?? 'Aksaray' }} İçi Aynı Gün Teslimat</span>
                </span>
                <span class="hidden sm:inline text-white/40">|</span>
                <span class="hidden sm:inline text-white/90">{{ $siteSettings['working_hours'] ?? 'Her gün 08:30 – 22:00' }}</span>
            </div>
            <div class="flex items-center gap-4 shrink-0">
                <a href="tel:{{ preg_replace('/\s+/', '', $siteSettings['phone'] ?? '05412158412') }}" class="inline-flex items-center gap-1.5 hover:text-leaf-100 transition font-medium">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>
                    <span>{{ $siteSettings['phone'] ?? '0541 215 84 12' }}</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Ana Header (2 Kademeli Kurumsal E-Ticaret Başlığı) --}}
    <header x-data="{ mobileMenu: false }" class="sticky top-0 z-40 bg-white border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-18 sm:h-20 flex items-center justify-between gap-3 sm:gap-6">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="shrink-0 flex items-center">
                    <img
                        src="{{ asset('images/logo.png') }}?v={{ @filemtime(public_path('images/logo.png')) ?: 1 }}"
                        alt="{{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }}"
                        class="h-10 sm:h-12 md:h-13 w-auto object-contain"
                    >
                </a>

                {{-- Arama Çubuğu (Masaüstü) --}}
                <form action="{{ route('home') }}" method="GET" class="hidden md:flex flex-1 max-w-xl">
                    <div class="relative w-full flex items-center">
                        <span class="pointer-events-none absolute left-3.5 text-muted">
                            <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                        </span>
                        <input
                            type="search"
                            name="q"
                            placeholder="Gül buketi, orkide, saksı çiçeği ara..."
                            class="w-full h-11 pl-10 pr-24 rounded-lg border border-line bg-surface text-sm text-ink placeholder:text-muted focus:bg-white focus:border-brand-600 focus:ring-brand-600"
                        >
                        <button type="submit" class="absolute right-1.5 h-8 px-4 rounded-md bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold transition cursor-pointer">
                            Ara
                        </button>
                    </div>
                </form>

                {{-- Sağ Aksiyonlar --}}
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    @auth
                        <div x-data="{ open: false }" class="relative">
                            <button
                                type="button"
                                @click="open = !open"
                                @click.outside="open = false"
                                class="h-10 px-3 rounded-lg border border-line hover:border-brand-600/40 bg-white text-sm font-semibold text-ink inline-flex items-center gap-2 transition cursor-pointer"
                            >
                                <span class="w-6 h-6 rounded-full bg-brand-50 text-brand-600 inline-flex items-center justify-center text-xs font-bold">
                                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <span class="hidden sm:inline max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                                <svg class="w-3.5 h-3.5 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                            </button>

                            <div
                                x-show="open"
                                x-cloak
                                x-transition
                                class="absolute right-0 mt-2 w-52 rounded-xl bg-white border border-line shadow-lg py-1.5 z-50"
                            >
                                <div class="px-3.5 py-2 border-b border-line">
                                    <p class="text-xs font-semibold text-ink truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-[11px] text-muted">{{ auth()->user()->role->label() }}</p>
                                </div>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-3.5 py-2 text-sm text-ink hover:bg-surface">Yönetim Paneli</a>
                                    <a href="{{ route('craftsman.index') }}" class="block px-3.5 py-2 text-sm text-ink hover:bg-surface">Usta Atölye Ekranı</a>
                                @elseif(auth()->user()->isCraftsman())
                                    <a href="{{ route('craftsman.index') }}" class="block px-3.5 py-2 text-sm text-ink hover:bg-surface">Usta Atölye Ekranı</a>
                                @endif
                                @if(auth()->user()->isCustomer() || auth()->user()->isAdmin())
                                    <a href="{{ route('customer.account') }}" class="block px-3.5 py-2 text-sm text-ink hover:bg-surface">Hesabım</a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}" class="border-t border-line mt-1 pt-1">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3.5 py-2 text-sm font-medium text-rose-brand-600 hover:bg-rose-brand-50 cursor-pointer">
                                        Çıkış Yap
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="h-10 px-3 sm:px-4 rounded-lg border border-line hover:border-brand-600/40 text-sm font-semibold text-ink inline-flex items-center gap-1.5 transition">
                            <svg class="w-4 h-4 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            <span>Giriş</span>
                        </a>
                        <a href="{{ route('register') }}" class="hidden sm:inline-flex h-10 px-4 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold items-center transition">
                            Üye Ol
                        </a>
                    @endauth

                    <button
                        type="button"
                        @click="mobileMenu = !mobileMenu"
                        aria-label="Menü"
                        class="md:hidden h-10 w-10 rounded-lg border border-line inline-flex items-center justify-center text-ink"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobil Çekmece --}}
        <div x-show="mobileMenu" x-cloak class="md:hidden border-t border-line bg-surface px-4 py-4 space-y-3">
            <form action="{{ route('home') }}" method="GET" class="flex gap-2">
                <input
                    type="search"
                    name="q"
                    placeholder="Çiçek ara..."
                    class="flex-1 h-10 px-3 rounded-lg border border-line bg-white text-ink"
                >
                <button type="submit" class="px-4 h-10 rounded-lg bg-brand-600 text-white text-sm font-semibold">Ara</button>
            </form>
            @guest
                <div class="grid grid-cols-2 gap-2 pt-1">
                    <a href="{{ route('login') }}" class="h-10 rounded-lg border border-line bg-white text-center leading-10 text-sm font-semibold text-ink">Giriş Yap</a>
                    <a href="{{ route('register') }}" class="h-10 rounded-lg bg-brand-600 text-center leading-10 text-sm font-semibold text-white">Üye Ol</a>
                </div>
            @endguest
        </div>
    </header>

    <main class="flex-1">
        @if(session('status'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div class="rounded-lg border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-700 font-medium">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Alt Bilgi (Footer) --}}
    <footer class="bg-brand-900 text-white mt-16 border-t-4 border-leaf-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="space-y-3">
                <img
                    src="{{ asset('images/logo-light.png') }}?v={{ @filemtime(public_path('images/logo-light.png')) ?: 1 }}"
                    alt="{{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }}"
                    class="h-11 w-auto object-contain"
                >
                <p class="text-sm text-white/75 leading-relaxed max-w-sm">
                    {{ $siteSettings['site_owner'] ?? 'Deste Çiçekçilik Yunus Kargın' }} — {{ $siteSettings['city'] ?? 'Aksaray' }} içi günlük taze çiçek, buket, saksı ve özel aranjman teslimatı.
                </p>
            </div>

            <div class="space-y-2.5">
                <h3 class="text-sm font-bold uppercase tracking-wider text-leaf-500">İletişim</h3>
                <p class="text-sm text-white/80">{{ $siteSettings['address'] ?? 'Aksaray Merkez' }}</p>
                <p class="text-sm text-white/80">Telefon: {{ $siteSettings['phone'] ?? '0541 215 84 12' }}</p>
                <p class="text-sm text-white/80">{{ $siteSettings['working_hours'] ?? 'Her gün 08:30 – 22:00' }}</p>
            </div>

            <div class="space-y-2.5">
                <h3 class="text-sm font-bold uppercase tracking-wider text-leaf-500">Hızlı Erişim</h3>
                <ul class="space-y-1.5 text-sm text-white/80">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition">Ana Sayfa</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition">Üye Girişi</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-white transition">Hızlı Üyelik</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-white/60">
                <span>&copy; {{ date('Y') }} {{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }}. Tüm hakları saklıdır.</span>
                <span>{{ $siteSettings['city'] ?? 'Aksaray' }}</span>
            </div>
        </div>
    </footer>
</body>
</html>
