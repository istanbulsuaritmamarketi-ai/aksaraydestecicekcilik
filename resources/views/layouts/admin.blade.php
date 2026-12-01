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

                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.orders.*') ? 'bg-brand-600 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0 text-leaf-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25c-.669 0-1.189-.578-1.119-1.243l1.263-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/></svg>
                    <span>Siparişler &amp; Fişler</span>
                </a>

                <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.customers.*') ? 'bg-brand-600 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0 text-leaf-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg>
                    <span>Müşteriler &amp; Üyeler</span>
                </a>

                <div class="pt-3 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-white/40">
                    Katalog Yönetimi
                </div>

                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium {{ request()->routeIs('admin.categories.*') ? 'bg-brand-600 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h10M7 12h10M7 17h6"/></svg>
                    <span>Kategoriler</span>
                </a>

                <a href="{{ route('admin.products.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium {{ request()->routeIs('admin.products.*') ? 'bg-brand-600 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <span>Çiçek &amp; Ürünler</span>
                </a>

                <a href="{{ route('admin.custom_bouquet.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium {{ request()->routeIs('admin.custom_bouquet.*') ? 'bg-brand-600 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0 text-leaf-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456Z"/></svg>
                    <span>Buket Tasarım Elemanları</span>
                </a>

                <a href="{{ route('admin.prices.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium {{ request()->routeIs('admin.prices.*') ? 'bg-brand-600 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    <span>Özel Gün Fiyatları</span>
                </a>

                <div class="pt-3 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-white/40">
                    Aksaray Teslimat Motoru
                </div>

                <a href="{{ route('admin.regions.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium {{ request()->routeIs('admin.regions.*') ? 'bg-brand-600 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10a6 6 0 1 1 12 0c0 4.314-6 10-6 10Z"/><circle cx="12" cy="11" r="2"/></svg>
                    <span>Teslimat Bölgeleri</span>
                </a>

                <a href="{{ route('admin.slots.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium {{ request()->routeIs('admin.slots.*') ? 'bg-brand-600 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/></svg>
                    <span>Saat Dilimleri</span>
                </a>

                <div class="pt-3 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-white/40">
                    Atölye &amp; Operasyon
                </div>

                <a href="{{ route('craftsman.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium text-white/75 hover:bg-white/10 hover:text-white">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path stroke-linecap="round" d="M8 21h8M12 17v4"/></svg>
                    <span>Usta KDS Ekranı</span>
                </a>

                <div class="pt-3 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-white/40">
                    İçerik, Vitrin &amp; SEO
                </div>

                <a href="{{ route('admin.homepage.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium {{ request()->routeIs('admin.homepage.*') ? 'bg-brand-600 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0 text-leaf-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5a1.5 1.5 0 001.5-1.5V4.5a1.5 1.5 0 00-1.5-1.5H3.75a1.5 1.5 0 00-1.5 1.5v15a1.5 1.5 0 001.5 1.5z"/></svg>
                    <span>Ana Sayfa &amp; Banner</span>
                </a>

                <a href="{{ route('admin.reviews.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium {{ request()->routeIs('admin.reviews.*') ? 'bg-brand-600 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z"/></svg>
                    <span>Müşteri Yorumları</span>
                </a>

                <a href="{{ route('admin.blog.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium {{ request()->routeIs('admin.blog.*') ? 'bg-brand-600 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
                    <span>Bakım Rehberi &amp; Blog</span>
                </a>

                <div class="pt-3 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-white/40">
                    Sistem Ayarları
                </div>

                <a href="{{ route('admin.feature-flags.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium {{ request()->routeIs('admin.feature-flags.*') ? 'bg-brand-600 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1zM4 22v-7"/></svg>
                    <span>Modül Aç / Kapa</span>
                </a>

                <a href="{{ route('admin.automations.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium {{ request()->routeIs('admin.automations.*') ? 'bg-brand-600 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0 text-leaf-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/></svg>
                    <span>PayTR, WhatsApp &amp; SMS</span>
                </a>

                <a href="{{ route('admin.legal.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium {{ request()->routeIs('admin.legal.*') ? 'bg-brand-600 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2z"/></svg>
                    <span>Sözleşmeler &amp; Yasal</span>
                </a>

                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium {{ request()->routeIs('admin.settings.*') ? 'bg-brand-600 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                    <span>Site &amp; İletişim</span>
                </a>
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
                <div class="flex items-center gap-2">
                    @yield('header_actions')
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-md bg-brand-50 text-brand-600 border border-brand-100">
                        Aksaray • Deste Çiçekçilik
                    </span>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6">
                @if(session('status'))
                    <div class="mb-5 rounded-lg border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-700 font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 rounded-lg border border-rose-brand-100 bg-rose-brand-50 px-4 py-3 text-sm text-rose-brand-600">
                        {{ $errors->first() }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
