@extends('layouts.storefront')

@section('title', 'Sipariş Takibi — ' . ($siteSettings['site_name'] ?? 'Deste Çiçekçilik'))

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">
        <div class="text-center space-y-2">
            <span class="text-xs font-bold uppercase tracking-wider text-leaf-500">Aksaray Butik Çiçek Takip</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-brand-900 tracking-tight">Sipariş Durumu Takibi</h1>
            <p class="text-xs sm:text-sm text-muted max-w-md mx-auto">
                Siparişinizin atölye hazırlık, fotoğraf teyidi ve kurye teslimat aşamasını canlı izleyebilirsiniz.
            </p>
        </div>

        {{-- Arama Kutusu --}}
        <div class="bg-white rounded-2xl border border-line p-4 sm:p-5 shadow-xs max-w-lg mx-auto">
            <form action="{{ route('checkout.track') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
                <input
                    type="text"
                    name="order_number"
                    aria-label="Sipariş numarası"
                    value="{{ $searchedNumber }}"
                    placeholder="Örn: DST-20261119-XXXX"
                    required
                    class="flex-1 min-w-0 h-11 px-3.5 rounded-xl border border-line font-mono text-xs text-ink focus:border-brand-600 focus:ring-brand-600 uppercase"
                >
                <input
                    type="text"
                    name="phone"
                    aria-label="Telefonunuzun son 4 hanesi"
                    inputmode="numeric"
                    maxlength="4"
                    pattern="[0-9]{4}"
                    placeholder="Tel. son 4 hane"
                    class="sm:w-36 h-11 px-3.5 rounded-xl border border-line font-mono text-xs text-ink focus:border-brand-600 focus:ring-brand-600"
                >
                <button type="submit" class="h-11 px-5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition">
                    Sorgula
                </button>
            </form>
        </div>

        @if($order)
@satisacik
            @if($ayrintiGorunur && (request()->boolean('payment_failed') || ($order->payment_method === \App\Enums\PaymentMethod::PayTR && $order->payment_status !== \App\Enums\PaymentStatus::Paid)))
                <div class="bg-rose-brand-50 border border-rose-brand-100 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="text-xs text-rose-brand-700 space-y-0.5">
                        <p class="font-bold text-sm">Kart Ödemesi Tamamlanmadı</p>
                        <p>Siparişiniz kaydedildi ancak PayTR kart ödemesi henüz onaylanmadı. Aşağıdan tekrar ödeme yapabilirsiniz.</p>
                    </div>
                    <a href="{{ route('checkout.paytr.iframe', $order->order_number) }}" class="h-10 px-4 rounded-xl bg-rose-brand-600 hover:bg-rose-brand-700 text-white text-xs font-bold inline-flex items-center justify-center shrink-0 transition">
                        Kart ile Tekrar Öde
                    </a>
                </div>
            @endif
@endsatisacik

            {{-- Sipariş Bilgi Kartı --}}
            <div class="bg-white rounded-3xl border border-line p-6 sm:p-8 space-y-6 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-line pb-4">
                    <div>
                        <span class="text-xs text-muted">Sipariş Numarası</span>
                        <h2 class="text-lg font-extrabold text-brand-900 font-mono">{{ $order->order_number }}</h2>
                    </div>

                    <div>
                        <span class="px-3 py-1.5 rounded-full text-xs font-bold border {{ $order->status->badgeClasses() }}">
                            {{ $order->status->label() }}
                        </span>
                    </div>
                </div>

                {{-- Canlı İlerleme Çizelgesi (Timeline) --}}
                <div class="space-y-4 pt-2">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-muted">Aşama Takibi</h3>

                    @php
                        $steps = [
                            \App\Enums\OrderStatus::Pending->value => ['title' => 'Sipariş Alındı', 'desc' => 'Siparişiniz sisteme kaydedildi'],
                            \App\Enums\OrderStatus::Preparing->value => ['title' => 'Atölyede Hazırlanıyor', 'desc' => 'Ustamıza iletildi, taze çiçekler diziliyor'],
                            \App\Enums\OrderStatus::PhotoReview->value => ['title' => 'Fotoğrafı Eklendi', 'desc' => 'Çiçeğin atölyede çekilmiş gerçek görseli sisteme yüklendi'],
                            \App\Enums\OrderStatus::Approved->value => ['title' => 'Hazırlandı', 'desc' => 'Tasarım tamamlandı, kurye teslimine hazır'],
                            \App\Enums\OrderStatus::OnDelivery->value => ['title' => 'Kuryede', 'desc' => 'Aksaray içinde teslimat adresine yöneldi'],
                            \App\Enums\OrderStatus::Delivered->value => ['title' => 'Teslim Edildi', 'desc' => 'Alıcıya tebessümle teslim edildi'],
                        ];

                        $statusOrder = array_keys($steps);
                        $currentIndex = array_search($order->status->value, $statusOrder, true);
                        if ($currentIndex === false && $order->status === \App\Enums\OrderStatus::Cancelled) {
                            $currentIndex = -1;
                        }
                    @endphp

                    <div class="relative pl-6 space-y-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-line">
                        @foreach($steps as $key => $info)
                            @php
                                $stepIndex = array_search($key, $statusOrder, true);
                                $isCompleted = $currentIndex !== -1 && $stepIndex <= $currentIndex;
                                $isCurrent = $stepIndex === $currentIndex;
                            @endphp
                            <div class="relative">
                                <span class="absolute -left-6 top-1 w-4 h-4 rounded-full border-2 transition {{ $isCompleted ? 'bg-brand-600 border-brand-600' : 'bg-white border-line' }} {{ $isCurrent ? 'ring-4 ring-brand-100' : '' }}"></span>
                                <div>
                                    <h4 class="text-xs font-bold {{ $isCompleted ? 'text-brand-900' : 'text-muted' }}">
                                        {{ $info['title'] }}
                                    </h4>
                                    <p class="text-[11px] text-muted">{{ $info['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @unless($ayrintiGorunur)
                    <div class="p-4 rounded-2xl bg-surface border border-line text-xs text-ink/80">
                        @if($telefonHatali)
                            <p class="font-bold text-rose-brand-700">Telefonun son 4 hanesi bu siparişle eşleşmedi.</p>
                        @endif
                        <p>Çiçeğinizin fotoğrafını ve teslimat ayrıntılarını görmek için sipariş verirken yazdığınız telefon numarasının son 4 hanesini yukarıya girin.</p>
                    </div>
                @else
                {{-- Atölye Fotoğraf Onayı (Varsa) --}}
                @if($order->proof_photo_path)
                    <div class="p-4 rounded-2xl bg-surface border border-line space-y-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-brand-900 flex items-center gap-2">
                            <svg class="w-4 h-4 text-leaf-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z"/><circle cx="12" cy="13" r="3"/></svg>
                            <span>Atölyemizde Hazırlanan Çiçeğinizin Fotoğrafı</span>
                        </span>
                        <div class="aspect-4/3 rounded-xl overflow-hidden bg-white border border-line max-w-sm relative group">
                            <img src="{{ $order->proof_photo_url }}" alt="Hazırlanan Çiçek" class="w-full h-full object-cover" loading="eager">
                            <a href="{{ $order->proof_photo_url }}" target="_blank" class="absolute bottom-2 right-2 px-2.5 py-1 rounded-lg bg-black/70 hover:bg-black text-white text-[11px] font-semibold transition">
                                Tam Boyut ↗
                            </a>
                        </div>
                    </div>
                @endif

                {{-- Özet Detaylar --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs pt-4 border-t border-line">
                    <div>
                        <span class="text-muted block">Alıcı:</span>
                        <strong class="text-ink text-sm">{{ $order->recipient_name }}</strong>
                    </div>

                    <div>
                        <span class="text-muted block">Teslimat Tarihi:</span>
                        <strong class="text-ink text-sm">{{ \Illuminate\Support\Carbon::parse($order->delivery_date)->format('d.m.Y') }}</strong>
                        <p class="text-muted">{{ $order->delivery_time_slot }}</p>
                    </div>

                    <div class="sm:col-span-2">
                        <span class="text-muted block">Teslimat Adresi:</span>
                        <p class="text-ink font-semibold mt-0.5">{{ $order->delivery_district }} / {{ $order->delivery_city }}</p>
                        <p class="text-ink/80 mt-0.5">{{ $order->delivery_address }}</p>
                    </div>
                </div>

                {{-- WhatsApp Butonu --}}
                <div class="pt-2">
@satisacik
                    <a
                        href="{{ $order->whatsapp_share_url }}"
                        target="_blank"
                        rel="noopener"
                        class="w-full h-11 rounded-xl bg-leaf-500 hover:bg-leaf-600 text-white font-bold text-xs shadow-xs transition flex items-center justify-center gap-2"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        <span>Siparişim Hakkında WhatsApp'tan Bilgi Al</span>
                    </a>
@else
                    <a
                        href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412')) }}?text={{ urlencode('Merhaba, #' . $order->order_number . ' numaralı siparişim hakkında bilgi almak istiyorum.') }}"
                        target="_blank"
                        rel="noopener"
                        class="w-full h-11 rounded-xl bg-leaf-500 hover:bg-leaf-600 text-white font-bold text-xs shadow-xs transition flex items-center justify-center gap-2"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        <span>Siparişim Hakkında WhatsApp'tan Bilgi Al</span>
                    </a>
@endsatisacik
                </div>
                @endunless
            </div>
        @elseif($searchedNumber)
            <div class="p-8 rounded-2xl bg-white border border-line text-center max-w-md mx-auto space-y-2">
                <p class="font-bold text-ink">"{{ $searchedNumber }}" numaralı sipariş bulunamadı</p>
                <p class="text-xs text-muted">Lütfen sipariş numaranızı kontrol ederek tekrar deneyiniz.</p>
            </div>
        @endif
    </div>
@endsection
