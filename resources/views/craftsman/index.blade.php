<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Usta Atölye Ekranı (KDS) — Deste Çiçekçilik Aksaray</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    <style>
        /* Tablete özel tam ekran KDS optimizasyonları */
        body {
            background-color: #0b170e;
            color: #f0fdf4;
            font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
            touch-action: manipulation;
            user-select: none;
            -webkit-user-select: none;
        }

        .kds-card {
            background: #142419;
            border: 1px solid rgba(255, 255, 255, 0.12);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .kds-card:hover {
            border-color: rgba(74, 222, 128, 0.4);
        }

        .pulse-urgent {
            animation: pulse-border 1.5s infinite;
        }

        @keyframes pulse-border {
            0%, 100% { border-color: rgba(239, 68, 68, 0.8); box-shadow: 0 0 15px rgba(239, 68, 68, 0.4); }
            50% { border-color: rgba(239, 68, 68, 0.2); box-shadow: 0 0 5px rgba(239, 68, 68, 0.1); }
        }

        .pulse-approved {
            animation: pulse-green 1.5s infinite;
        }

        @keyframes pulse-green {
            0%, 100% { border-color: rgba(34, 197, 94, 0.9); box-shadow: 0 0 15px rgba(34, 197, 94, 0.4); }
            50% { border-color: rgba(34, 197, 94, 0.3); box-shadow: 0 0 5px rgba(34, 197, 94, 0.1); }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased">

    {{-- KDS ÜST ÇUBUK (TABLET & OPERASYON BAŞLIĞI) --}}
    <header class="bg-[#0f1f13] border-b border-white/10 px-4 sm:px-6 py-3 sticky top-0 z-40 flex flex-wrap items-center justify-between gap-3 shadow-md">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo-light.png') }}" alt="Deste Çiçekçilik" class="h-8 w-auto">
            <div class="hidden sm:block">
                <span class="text-xs font-extrabold px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                    ATÖLYE KDS
                </span>
            </div>
            <div class="text-xs text-white/60 font-mono hidden md:inline">
                Aksaray Çiçek Hazırlık Ekranı
            </div>
        </div>

        {{-- Canlı Aksaray Saati & Ses & Tam Ekran Kontrolleri --}}
        <div class="flex items-center gap-2 sm:gap-3">
            <div id="kds-clock" class="font-mono text-sm sm:text-base font-extrabold text-emerald-400 bg-black/30 px-3 py-1.5 rounded-lg border border-white/10">
                00:00:00
            </div>

            {{-- Ses / Anons Butonu --}}
            <button
                type="button"
                id="btn-sound-toggle"
                onclick="toggleSound()"
                class="h-9 px-3 rounded-lg text-xs font-bold transition flex items-center gap-1.5 cursor-pointer bg-emerald-700 hover:bg-emerald-600 text-white"
                title="Yeni sipariş düştüğünde zil ve Türkçe sesli anonsu açar/kapatır"
            >
                <span id="sound-icon">🔊</span>
                <span id="sound-text">Ses: Açık</span>
            </button>

            {{-- Tam Ekran Butonu --}}
            <button
                type="button"
                onclick="toggleFullscreen()"
                class="h-9 px-3 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xs font-semibold hidden sm:flex items-center gap-1.5 transition cursor-pointer"
                title="Tablette tam ekran yap"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                <span>Tam Ekran</span>
            </button>

            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="h-9 px-3 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xs font-semibold flex items-center transition">
                    Yönetim ↗
                </a>
            @endif

            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="h-9 px-2.5 rounded-lg bg-red-900/40 hover:bg-red-800 text-red-200 text-xs font-semibold transition cursor-pointer">
                    Çıkış
                </button>
            </form>
        </div>
    </header>

    {{-- DURUM VE SEÇİM FİLTRE ŞERİDİ --}}
    <nav class="bg-[#0c180f] border-b border-white/10 px-4 sm:px-6 py-2.5 overflow-x-auto flex items-center gap-2">
        <a
            href="{{ route('craftsman.index') }}"
            class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition shrink-0 flex items-center gap-2 {{ empty($statusFilter) ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white/5 text-white/70 hover:bg-white/10 hover:text-white' }}"
        >
            <span>Tümü</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ empty($statusFilter) ? 'bg-white/25 text-white' : 'bg-white/10 text-white/60' }}">{{ $allCount }}</span>
        </a>

        <a
            href="{{ route('craftsman.index', ['status' => 'pending']) }}"
            class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition shrink-0 flex items-center gap-2 {{ $statusFilter === 'pending' ? 'bg-amber-600 text-white shadow-sm' : 'bg-white/5 text-amber-300/80 hover:bg-white/10 hover:text-amber-200' }}"
        >
            <span>Yeni Siparişler</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-amber-400/20 text-amber-200">{{ $pendingCount }}</span>
        </a>

        <a
            href="{{ route('craftsman.index', ['status' => 'preparing']) }}"
            class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition shrink-0 flex items-center gap-2 {{ $statusFilter === 'preparing' ? 'bg-sky-600 text-white shadow-sm' : 'bg-white/5 text-sky-300/80 hover:bg-white/10 hover:text-sky-200' }}"
        >
            <span>Hazırlanıyor</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-sky-400/20 text-sky-200">{{ $preparingCount }}</span>
        </a>

        <a
            href="{{ route('craftsman.index', ['status' => 'photo_review']) }}"
            class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition shrink-0 flex items-center gap-2 {{ $statusFilter === 'photo_review' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white/5 text-indigo-300/80 hover:bg-white/10 hover:text-indigo-200' }}"
        >
            <span>Fotoğrafı Eklendi</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-indigo-400/20 text-indigo-200">{{ $photoReviewCount }}</span>
        </a>

        <a
            href="{{ route('craftsman.index', ['status' => 'approved']) }}"
            class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition shrink-0 flex items-center gap-2 {{ $statusFilter === 'approved' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white/5 text-emerald-300/80 hover:bg-white/10 hover:text-emerald-200' }}"
        >
            <span>Hazır</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-emerald-400/20 text-emerald-200">{{ $approvedCount }}</span>
        </a>

        <a
            href="{{ route('craftsman.index', ['status' => 'on_delivery']) }}"
            class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition shrink-0 flex items-center gap-2 {{ $statusFilter === 'on_delivery' ? 'bg-teal-600 text-white shadow-sm' : 'bg-white/5 text-teal-300/80 hover:bg-white/10 hover:text-teal-200' }}"
        >
            <span>Kuryede</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-teal-400/20 text-teal-200">{{ $onDeliveryCount }}</span>
        </a>
    </nav>

    {{-- BİLDİRİM VE UYARI MESAJLARI --}}
    @if(session('status'))
        <div class="mx-4 sm:mx-6 mt-4 p-3.5 rounded-xl bg-emerald-950/80 border border-emerald-500/40 text-emerald-200 text-xs font-semibold flex items-center justify-between shadow-lg">
            <div class="flex items-center gap-2">
                <span>✓</span>
                <span>{{ session('status') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-white">✕</button>
        </div>
    @endif

    @if($errors->any())
        <div class="mx-4 sm:mx-6 mt-4 p-3.5 rounded-xl bg-rose-950/80 border border-rose-500/40 text-rose-200 text-xs font-semibold flex items-center justify-between shadow-lg">
            <div class="flex items-center gap-2">
                <span>⚠️</span>
                <span>{{ $errors->first() }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-400 hover:text-white">✕</button>
        </div>
    @endif

    {{-- KDS SİPARİŞ KARTLARI IZGARASI --}}
    <main class="flex-1 p-4 sm:p-6 overflow-y-auto">
        @if($orders->isEmpty())
            <div class="max-w-md mx-auto my-16 text-center p-8 rounded-2xl bg-white/5 border border-white/10 space-y-3">
                <div class="text-4xl">🌸</div>
                <h3 class="text-base font-bold text-white">Hazırlık Bekleyen Sipariş Yok</h3>
                <p class="text-xs text-white/60 leading-relaxed">
                    Şu anda atölyede bekleyen sipariş bulunmuyor. Yeni bir sipariş geldiğinde zil çalacak ve Türkçe sesli anons yapılacaktır.
                </p>
            </div>
        @else
            <div id="orders-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                @foreach($orders as $order)
                    @php
                        $isUrgent = $order->delivery_date->isToday();
                        $cardClass = 'kds-card rounded-2xl p-4 flex flex-col justify-between space-y-4 shadow-lg';
                        if ($order->customer_revision_note) {
                            $cardClass .= ' pulse-urgent border-amber-500';
                        } elseif ($order->status === \App\Enums\OrderStatus::Approved) {
                            $cardClass .= ' pulse-approved border-emerald-500';
                        }
                    @endphp

                    <div id="order-card-{{ $order->id }}" class="{{ $cardClass }}">
                        {{-- KART ÜST BAŞLIĞI: NO, SAAT, DURUM --}}
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-2 border-b border-white/10 pb-3">
                                <div>
                                    <span class="text-base font-black tracking-wide text-white block">
                                        #{{ $order->order_number }}
                                    </span>
                                    <span class="text-[11px] font-semibold text-emerald-400">
                                        {{ $order->delivery_district }} / {{ $order->delivery_city }}
                                    </span>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $order->status->badgeClasses() }}">
                                    {{ $order->status->label() }}
                                </span>
                            </div>

                            {{-- Teslimat Zamanı & Alıcı Vurgusu --}}
                            <div class="bg-black/30 rounded-xl p-3 border border-white/10 space-y-1.5">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-white/60">Teslimat Saati:</span>
                                    <span class="font-extrabold text-amber-300">
                                        {{ $order->delivery_date->format('d.m.Y') }} ({{ $order->delivery_time_slot }})
                                    </span>
                                </div>
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-white/60">Alıcı:</span>
                                    <span class="font-bold text-white">{{ $order->recipient_name }}</span>
                                </div>
                                <div class="text-[11px] text-white/50 truncate">
                                    {{ $order->delivery_address }}
                                </div>
                            </div>

                            {{-- SİPARİŞ KALEMLERİ (ÇİÇEKLER & ADETLER) --}}
                            <div class="space-y-2">
                                <span class="text-[10px] uppercase tracking-wider font-extrabold text-white/40 block">
                                    Hazırlanacak Çiçekler:
                                </span>
                                <div class="space-y-2">
                                    @foreach($order->items as $item)
                                        <div class="p-2.5 rounded-xl bg-white/5 border border-white/10 flex items-center justify-between gap-2">
                                            <div class="min-w-0">
                                                <p class="font-bold text-white text-xs leading-snug">
                                                    {{ $item->product_name }}
                                                </p>
                                                @if($item->variant_name)
                                                    <span class="text-[10px] text-emerald-300 font-semibold">
                                                        {{ $item->variant_name }}
                                                    </span>
                                                @endif
                                            </div>
                                            <span class="shrink-0 text-sm font-black px-2.5 py-1 rounded-lg bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                                {{ $item->quantity }} Adet
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- DUYGUSAL ÇİÇEK KART NOTU --}}
                            @if($order->card_note)
                                <div class="p-3 rounded-xl bg-[#2b2518] border border-amber-500/30 text-amber-100 space-y-1">
                                    <div class="flex items-center justify-between text-[10px] font-bold text-amber-400 uppercase tracking-wider">
                                        <span>💌 Çiçek Kart Notu</span>
                                        <span>{{ $order->display_sender_name }}</span>
                                    </div>
                                    <p class="font-serif italic text-xs leading-relaxed text-amber-100/90">
                                        "{{ $order->card_note }}"
                                    </p>
                                </div>
                            @endif

                            {{-- MÜŞTERİ REVİZYON TALEBİ / UYARISI (VARSIN DİKKAT ÇEKSİN) --}}
                            @if($order->customer_revision_note)
                                <div class="p-3 rounded-xl bg-red-950/80 border border-red-500 text-red-200 space-y-1 animate-pulse">
                                    <div class="text-[11px] font-black uppercase tracking-wider flex items-center gap-1.5 text-red-400">
                                        <span>⚠️</span>
                                        <span>Müşteriden Düzeltme İsteği Geldi!</span>
                                    </div>
                                    <p class="text-xs font-semibold">
                                        "{{ $order->customer_revision_note }}"
                                    </p>
                                </div>
                            @endif

                            {{-- ATÖLYE NOTU (VARSIN) --}}
                            @if($order->workshop_notes && ! $order->customer_revision_note)
                                <div class="p-2.5 rounded-lg bg-white/5 border border-white/10 text-xs text-white/70">
                                    <span class="text-white/40 block text-[10px] uppercase font-bold">Usta Notu:</span>
                                    {{ $order->workshop_notes }}
                                </div>
                            @endif

                            {{-- HAZIRLANAN ÇİÇEK FOTOĞRAFI ÖNİZLEMESİ --}}
                            @if($order->proof_photo_path)
                                <div class="space-y-2">
                                    <span class="text-[10px] uppercase tracking-wider font-extrabold text-white/40 block">
                                        Çekilen Çiçek Fotoğrafı:
                                    </span>
                                    <div class="relative rounded-xl overflow-hidden border border-white/15 h-36 group bg-black/20">
                                        <img src="{{ $order->proof_photo_url }}" alt="Hazırlanan Çiçek" class="w-full h-full object-cover">
                                        <a href="{{ $order->proof_photo_url }}" target="_blank" class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-xs font-bold text-white">
                                            Büyük Boyutta Aç ↗
                                        </a>
                                    </div>

                                    {{-- Fotoğrafı Değiştirme / Yeniden Çekme Butonu --}}
                                    <form action="{{ route('craftsman.proof', $order) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <label class="w-full py-1.5 px-3 rounded-lg bg-white/10 hover:bg-white/20 text-white/80 hover:text-white text-[11px] font-semibold transition flex items-center justify-center gap-1.5 cursor-pointer border border-white/10">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                                            <span>Fotoğrafı Değiştir / Yenisini Çek</span>
                                            <input type="file" name="proof_photo" accept="image/*" capture="environment" class="hidden" onchange="this.form.submit()">
                                        </label>
                                    </form>

                                    <a
                                        href="{{ $order->whatsapp_photo_message_url }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="w-full h-9 rounded-xl bg-[#25D366] hover:bg-[#20ba5a] text-white text-xs font-bold flex items-center justify-center gap-1.5 transition"
                                        title="WhatsApp üzerinden müşteriye taze çiçek fotoğrafını ve sipariş takip linkini gönder"
                                    >
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.299.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.087-.179.182-.077.357.101.174.449.741.964 1.2.662.59 1.221.773 1.394.86.173.087.275.072.376-.043.101-.116.433-.506.549-.68.116-.173.231-.144.39-.087s1.011.477 1.184.564.289.13.332.202c.043.073.043.419-.101.824z"/></svg>
                                        <span>Müşteriye Canlı Fotoğrafı Gönder</span>
                                    </a>
                                </div>
                            @endif
                        </div>

                        {{-- DOKUNMATİK AKSİYON BUTONLARI --}}
                        <div class="space-y-2 pt-2 border-t border-white/10">
                            {{-- Duruma Özel Aksiyonlar --}}
                            @if($order->status === \App\Enums\OrderStatus::Pending)
                                <form action="{{ route('craftsman.start', $order) }}" method="POST">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="w-full h-11 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-extrabold text-xs shadow-md transition flex items-center justify-center gap-2 cursor-pointer"
                                    >
                                        <span>▶ Hazırlamaya Başla</span>
                                    </button>
                                </form>
                            @elseif($order->status === \App\Enums\OrderStatus::Preparing)
                                {{-- Fotoğraf Yükleme Butonu & Gizli Form --}}
                                <form action="{{ route('craftsman.proof', $order) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <label class="w-full h-11 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-extrabold text-xs shadow-md transition flex items-center justify-center gap-2 cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z"/></svg>
                                        <span>📷 Fotoğraf Çek &amp; Kaydet (Hazır)</span>
                                        <input type="file" name="proof_photo" accept="image/*" capture="environment" class="hidden" onchange="this.form.submit()">
                                    </label>
                                </form>
                            @elseif($order->status === \App\Enums\OrderStatus::Approved || $order->status === \App\Enums\OrderStatus::PhotoReview)
                                @if($order->status === \App\Enums\OrderStatus::Approved)
                                    <div class="p-2 rounded-lg bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 text-xs font-bold text-center">
                                        ✓ Çiçek Hazırlandı!
                                    </div>
                                @endif
                                <form action="{{ route('craftsman.dispatch', $order) }}" method="POST">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="w-full h-11 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-xs shadow-md transition flex items-center justify-center gap-2 cursor-pointer"
                                    >
                                        <span>🚀 Kuryeye Ver (Dağıtıma Çıkar)</span>
                                    </button>
                                </form>
                            @elseif($order->status === \App\Enums\OrderStatus::OnDelivery)
                                <div class="p-2 rounded-lg bg-teal-500/20 border border-teal-500/40 text-teal-300 text-xs font-bold text-center flex items-center justify-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-teal-400 animate-pulse"></span>
                                    <span>Kurye Dağıtımda</span>
                                </div>

                                <form action="{{ route('craftsman.deliver', $order) }}" method="POST">
                                    @csrf
                                    <button
                                        type="submit"
                                        onclick="return confirm('#{{ $order->order_number }} numaralı siparişin teslim edildiğini onaylıyor musunuz?')"
                                        class="w-full h-11 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-xs shadow-md transition flex items-center justify-center gap-2 cursor-pointer"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                        <span>✓ Teslim Edildi (Siparişi Tamamla)</span>
                                    </button>
                                </form>

                                <a
                                    href="{{ $order->whatsapp_delivered_message_url }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="w-full h-9 rounded-xl bg-white/10 hover:bg-white/20 text-emerald-300 text-xs font-bold flex items-center justify-center gap-1.5 transition border border-emerald-500/30"
                                    title="Müşteriye teslim edildi mesajını WhatsApp üzerinden gönder"
                                >
                                    <span>📲 Müşteriye Teslim Bilgisi Gönder (WhatsApp)</span>
                                </a>
                            @endif

                            {{-- A4 Fiş & Kart Bas Butonu (Decision 5: SADECE A4) --}}
                            <a
                                href="{{ route('admin.orders.print_a4', $order) }}"
                                target="_blank"
                                class="w-full h-9 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition flex items-center justify-center gap-1.5"
                            >
                                <svg class="w-3.5 h-3.5 text-white/70" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                <span>Bölmeli Fiş &amp; Kart Bas</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    {{-- KDS SES VE CANLI POLLING JAVASCRIPT MOTORU --}}
    <script>
        let isSoundEnabled = true;
        let lastOrderId = {{ $latestId ?? 0 }};
        let audioContext = null;

        // Canlı Aksaray Saati
        function updateClock() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('tr-TR', { hour12: false });
            document.getElementById('kds-clock').textContent = timeStr;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Web Audio API ile Çiçekçi Karşılama Zili (Saf Sine Dalgalı Melodi)
        function playChime() {
            if (!isSoundEnabled) return;

            try {
                if (!audioContext) {
                    audioContext = new (window.AudioContext || window.webkitAudioContext)();
                }
                if (audioContext.state === 'suspended') {
                    audioContext.resume();
                }

                const now = audioContext.currentTime;

                // 1. Ton: 880 Hz (A5)
                const osc1 = audioContext.createOscillator();
                const gain1 = audioContext.createGain();
                osc1.type = 'sine';
                osc1.frequency.setValueAtTime(880, now);
                gain1.gain.setValueAtTime(0.3, now);
                gain1.gain.exponentialRampToValueAtTime(0.001, now + 0.6);
                osc1.connect(gain1);
                gain1.connect(audioContext.destination);
                osc1.start(now);
                osc1.stop(now + 0.6);

                // 2. Ton: 1320 Hz (E6 - 0.25 sn sonra)
                const osc2 = audioContext.createOscillator();
                const gain2 = audioContext.createGain();
                osc2.type = 'sine';
                osc2.frequency.setValueAtTime(1320, now + 0.25);
                gain2.gain.setValueAtTime(0.35, now + 0.25);
                gain2.gain.exponentialRampToValueAtTime(0.001, now + 1.0);
                osc2.connect(gain2);
                gain2.connect(audioContext.destination);
                osc2.start(now + 0.25);
                osc2.stop(now + 1.0);
            } catch (e) {
                console.warn('AudioContext ses hatası:', e);
            }
        }

        // Web Speech API ile Türkçe Sesli Anons
        function speakAnnouncement(text) {
            if (!isSoundEnabled || !('speechSynthesis' in window)) return;

            try {
                window.speechSynthesis.cancel();
                const utterance = new SpeechSynthesisUtterance(text);
                utterance.lang = 'tr-TR';
                utterance.rate = 1.0;
                utterance.pitch = 1.0;
                window.speechSynthesis.speak(utterance);
            } catch (e) {
                console.warn('SpeechSynthesis hatası:', e);
            }
        }

        // Ses Aç / Kapat Toggle
        function toggleSound() {
            isSoundEnabled = !isSoundEnabled;
            const btn = document.getElementById('btn-sound-toggle');
            const icon = document.getElementById('sound-icon');
            const text = document.getElementById('sound-text');

            if (isSoundEnabled) {
                btn.className = 'h-9 px-3 rounded-lg text-xs font-bold transition flex items-center gap-1.5 cursor-pointer bg-emerald-700 hover:bg-emerald-600 text-white';
                icon.textContent = '🔊';
                text.textContent = 'Ses: Açık';
                playChime();
            } else {
                btn.className = 'h-9 px-3 rounded-lg text-xs font-bold transition flex items-center gap-1.5 cursor-pointer bg-stone-800 hover:bg-stone-700 text-white/60';
                icon.textContent = '🔇';
                text.textContent = 'Ses: Kapalı';
            }
        }

        // Tam Ekran Toggle
        function toggleFullscreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(() => {});
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen().catch(() => {});
                }
            }
        }

        // Canlı Polling: Her 12 saniyede yeni sipariş kontrolü
        async function pollNewOrders() {
            try {
                const url = '{{ route('craftsman.poll') }}?last_id=' + lastOrderId;
                const response = await fetch(url, { credentials: 'same-origin' });
                if (!response.ok) return;

                const data = await response.json();

                if (data.has_new && data.new_count > 0) {
                    lastOrderId = data.latest_id;
                    playChime();

                    setTimeout(() => {
                        const anons = "Yeni sipariş geldi. " + (data.latest_time_slot ? "Teslimat: " + data.latest_time_slot : "");
                        speakAnnouncement(anons);
                    }, 800);

                    // Sayfayı yeni siparişleri göstermek üzere yenile
                    setTimeout(() => {
                        window.location.reload();
                    }, 2500);
                }
            } catch (err) {
                console.warn('Polling bağlantı hatası:', err);
            }
        }

        setInterval(pollNewOrders, 12000);
    </script>
</body>
</html>
