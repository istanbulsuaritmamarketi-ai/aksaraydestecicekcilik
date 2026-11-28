@extends('layouts.storefront')

@section('title', 'Siparişiniz Alındı: ' . $order->order_number . ' — ' . ($siteSettings['site_name'] ?? 'Deste Çiçekçilik'))

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16 space-y-8">
        {{-- Başarı Kartı --}}
        <div class="bg-white rounded-3xl border border-line p-6 sm:p-10 text-center space-y-4 shadow-sm">
            <div class="w-16 h-16 rounded-full bg-brand-50 text-brand-700 flex items-center justify-center mx-auto">
                <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
            </div>

            <div class="space-y-1">
                <span class="text-xs font-bold uppercase tracking-wider text-leaf-500">Teşekkür Ederiz</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-brand-900 tracking-tight">Siparişiniz Başarıyla Alındı!</h1>
                <p class="text-sm text-ink/75 max-w-md mx-auto leading-relaxed">
                    Sayın <strong>{{ $order->customer_name }}</strong>, siparişiniz Deste Çiçekçilik atölyemize ulaştı. Çiçeğiniz özenle hazırlanıp yola çıkacaktır.
                </p>
            </div>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-surface border border-line font-mono text-sm text-brand-900">
                <span class="text-muted text-xs font-sans">Sipariş No:</span>
                <strong>{{ $order->order_number }}</strong>
            </div>

            {{-- WhatsApp Hızlı Teyit Butonu --}}
            <div class="pt-2 max-w-md mx-auto">
                <a
                    href="{{ $order->whatsapp_share_url }}"
                    target="_blank"
                    rel="noopener"
                    class="w-full h-13 rounded-2xl bg-leaf-500 hover:bg-leaf-600 text-white font-bold text-sm shadow-md hover:shadow-lg transition flex items-center justify-center gap-2.5"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    <span>Yunus Usta'ya WhatsApp'tan İlet</span>
                </a>
                <p class="text-[11px] text-muted mt-1.5">Tıklayarak sipariş teyidini ve fotoğraf onayını WhatsApp üzerinden başlatabilirsiniz.</p>
            </div>
        </div>

        {{-- Havale / EFT Bilgileri (Seçildiyse) --}}
        @if($order->payment_method === \App\Enums\PaymentMethod::BankTransfer)
            <div class="bg-amber-50/70 border border-amber-200 rounded-2xl p-5 sm:p-6 space-y-3">
                <div class="flex items-center gap-2 text-amber-900 font-bold text-sm">
                    <svg class="w-5 h-5 text-amber-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                    <span>Havale / EFT Hesap Bilgileri</span>
                </div>
                <p class="text-xs text-amber-900/80 leading-relaxed">
                    Lütfen toplam <strong>{{ $order->formatted_total }}</strong> tutarındaki ödemeyi aşağıdaki IBAN hesabına, açıklama kısmına <strong>{{ $order->order_number }}</strong> sipariş numaranızı yazarak gönderiniz.
                </p>
                <div class="p-3 bg-white rounded-xl border border-amber-200/80 font-mono text-xs space-y-1">
                    <p><span class="text-muted">Banka:</span> <strong>{{ $siteSettings['bank_name'] ?? 'Ziraat Bankası — Aksaray Şubesi' }}</strong></p>
                    <p><span class="text-muted">Alıcı:</span> <strong>{{ $siteSettings['bank_account_holder'] ?? 'Yunus Kargın (Deste Çiçekçilik)' }}</strong></p>
                    <p><span class="text-muted">IBAN:</span> <strong class="select-all">{{ $siteSettings['bank_iban'] ?? 'TR12 0001 0002 0003 0004 0005 06' }}</strong></p>
                    <p><span class="text-muted">Açıklama:</span> <strong>{{ $order->order_number }}</strong></p>
                </div>
            </div>
        @endif

        {{-- PayPal Yurt Dışı / Gurbetçi Ödeme Bilgileri (Seçildiyse) --}}
        @if($order->payment_method === \App\Enums\PaymentMethod::PayPal)
            @php
                $paypalTarget = $siteSettings['paypal_email'] ?? 'destecicek@gmail.com';
                $isPaypalMe = !str_contains($paypalTarget, '@');
                $paypalUrl = $isPaypalMe
                    ? 'https://paypal.me/' . ltrim($paypalTarget, '@') . '/' . (int)$order->total_amount
                    : 'https://www.paypal.com/cgi-bin/webscr?cmd=_xclick&business=' . urlencode($paypalTarget) . '&item_name=' . urlencode('Deste Cicekcilik Siparis #' . $order->order_number) . '&amount=' . $order->total_amount . '&currency_code=EUR';
            @endphp
            <div class="bg-sky-50/80 border border-sky-200 rounded-2xl p-5 sm:p-6 space-y-4">
                <div class="flex items-center gap-2 text-sky-900 font-bold text-sm">
                    <svg class="w-5 h-5 text-sky-700" viewBox="0 0 24 24" fill="currentColor"><path d="M7.076 21.337H2.47a.641.641 0 0 1-.633-.74L4.944.901C5.026.382 5.474 0 5.998 0h7.46c2.57 0 4.578.543 5.69 1.81 1.01 1.15 1.304 2.42 1.012 4.296-.03.193-.07.397-.12.614-.803 3.518-3.155 5.534-7.006 5.534H9.76l-1.39 8.822a.642.642 0 0 1-.634.54l-.66.02z"/></svg>
                    <span>PayPal Yurt Dışı Ödeme Bilgileri</span>
                </div>
                <p class="text-xs text-sky-900/90 leading-relaxed">
                    Sayın müşterimiz, <strong>{{ $order->order_number }}</strong> numaralı siparişinizin tutarı <strong>{{ $order->formatted_total }}</strong>'dir. PayPal ile ödemenizi aşağıdaki butona tıklayarak güvenle tamamlayabilir veya PayPal e-posta hesabımıza gönderebilirsiniz.
                </p>
                <div class="p-3 bg-white rounded-xl border border-sky-200/80 font-mono text-xs space-y-1.5">
                    <p><span class="text-muted font-sans">PayPal Alıcı Hesabı:</span> <strong>{{ $siteSettings['paypal_email'] ?? 'destecicek@gmail.com' }}</strong></p>
                    <p><span class="text-muted font-sans">Sipariş Referans No:</span> <strong>#{{ $order->order_number }}</strong></p>
                </div>
                <div class="pt-1">
                    <a
                        href="{{ $paypalUrl }}"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#0070ba] hover:bg-[#005ea6] text-white font-bold text-xs shadow-sm transition"
                    >
                        <span>PayPal ile Şimdi Öde ↗</span>
                    </a>
                </div>
            </div>
        @endif

        {{-- Sipariş & Teslimat Bilgi Özeti --}}
        <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 space-y-4">
            <h2 class="text-sm font-bold text-brand-900 border-b border-line pb-3">Sipariş &amp; Teslimat Özeti</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <span class="text-muted block">Alıcı Adı Soyadı:</span>
                    <strong class="text-ink text-sm">{{ $order->recipient_name }}</strong>
                    <p class="text-muted font-mono mt-0.5">{{ $order->recipient_phone }}</p>
                </div>

                <div>
                    <span class="text-muted block">Teslimat Tarihi &amp; Saati:</span>
                    <strong class="text-ink text-sm">{{ \Illuminate\Support\Carbon::parse($order->delivery_date)->format('d.m.Y') }}</strong>
                    <p class="text-muted mt-0.5">{{ $order->delivery_time_slot }}</p>
                </div>

                <div class="sm:col-span-2">
                    <span class="text-muted block">Teslimat Adresi:</span>
                    <p class="text-ink font-semibold mt-0.5">{{ $order->delivery_district }} / {{ $order->delivery_city }}</p>
                    <p class="text-ink/80 mt-0.5">{{ $order->delivery_address }} @if($order->delivery_building_no) ({{ $order->delivery_building_no }}) @endif</p>
                    @if($order->delivery_notes)
                        <p class="text-muted italic mt-1">Kurye Notu: {{ $order->delivery_notes }}</p>
                    @endif
                </div>

                @if($order->card_note)
                    <div class="sm:col-span-2 p-3 bg-surface rounded-xl border border-line">
                        <span class="text-muted block text-[11px] uppercase font-bold tracking-wider">Çiçek Kart Notu:</span>
                        <p class="font-semibold text-brand-900 italic mt-1">"{{ $order->card_note }}"</p>
                        <p class="text-[11px] text-muted mt-1">Karttaki İsim: <strong>{{ $order->display_sender_name }}</strong></p>
                    </div>
                @endif
            </div>

            {{-- Ürünler Listesi --}}
            <div class="pt-3 border-t border-line space-y-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-muted">Siparişteki Çiçekler:</span>
                @foreach($order->items as $item)
                    <div class="flex items-center justify-between text-xs py-1">
                        <div>
                            <span class="font-bold text-ink">{{ $item->product_name }}</span>
                            @if($item->variant_name)
                                <span class="text-muted">({{ $item->variant_name }})</span>
                            @endif
                            <span class="text-muted">× {{ $item->quantity }}</span>
                        </div>
                        <span class="font-extrabold text-brand-900">{{ number_format($item->line_total, 2, ',', '.') }} ₺</span>
                    </div>
                @endforeach
            </div>

            <div class="pt-3 border-t border-line flex items-baseline justify-between text-sm font-bold">
                <span class="text-brand-900">Ödenen / Ödenecek Tutar:</span>
                <span class="text-lg font-extrabold text-brand-900">{{ $order->formatted_total }}</span>
            </div>
        </div>

        {{-- Alt Aksiyonlar --}}
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
            <a
                href="{{ route('checkout.track', $order->order_number) }}"
                class="w-full sm:w-auto h-11 px-5 rounded-xl border border-line hover:border-brand-600/40 bg-white text-ink text-xs font-bold transition flex items-center justify-center gap-2"
            >
                <svg class="w-4 h-4 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/></svg>
                <span>Sipariş Durumunu Canlı Takip Et</span>
            </a>

            <a
                href="{{ route('home') }}"
                class="w-full sm:w-auto h-11 px-5 rounded-xl bg-surface hover:bg-line text-ink text-xs font-bold transition flex items-center justify-center"
            >
                <span>Alışverişe Devam Et</span>
            </a>
        </div>
    </div>
@endsection
