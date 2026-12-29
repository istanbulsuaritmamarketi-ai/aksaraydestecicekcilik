@extends('layouts.admin')

@section('title', 'Sipariş #' . $order->order_number . ' — Deste Çiçekçilik')
@section('page_title', 'Sipariş Detayı #' . $order->order_number)

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders.index') }}" class="h-9 px-3 rounded-lg border border-[#e5e9e4] bg-white text-xs font-semibold text-[#59645b] hover:bg-[#f7f9f6] flex items-center gap-1.5 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Siparişlere Dön
            </a>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border {{ $order->status->badgeClasses() }}">
                {{ $order->status->label() }}
            </span>
            <span class="text-xs text-[#7d887f]">
                {{ $order->created_at->format('d.m.Y H:i') }}
            </span>
        </div>

        <div class="flex items-center gap-2">
            {{-- Bölmeli A4 Fiş ve Kart Bas Butonu (Yeniçiçek 4'lü/8 Bölmeli Şablon) --}}
            <a
                href="{{ route('admin.orders.print_a4', $order) }}"
                target="_blank"
                class="h-9 px-4 rounded-lg bg-[#18201a] hover:bg-black text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition"
                title="4'lü / 8 Bölmeli Perforajlı Kağıda Fiş & Kart Bas"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Bölmeli Fiş &amp; Kart Bas</span>
            </a>

            {{-- Müşteriye WhatsApp Bildirimi --}}
            @php
                $cleanCustomerPhone = \App\Services\WhatsAppService::sanitizePhone($order->customer_phone);
                $custMsg = "Merhaba Sayın {$order->customer_name},\n\nDeste Çiçekçilik siparişiniz (#{$order->order_number}) hakkında bilgilendirme:\nDurum: {$order->status->label()}\n\nCanlı sipariş takibi: " . \App\Services\WhatsAppService::getTrackingUrl($order);
            @endphp
            <a
                href="https://wa.me/{{ \App\Support\Telefon::wa($cleanCustomerPhone) }}?text={{ rawurlencode($custMsg) }}"
                target="_blank"
                rel="noopener"
                class="h-9 px-3 rounded-lg bg-[#25D366] hover:bg-[#20ba5a] text-white text-xs font-semibold flex items-center gap-1.5 transition"
                title="Müşteriye WhatsApp ile sipariş durumu mesajı gönder"
            >
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.299.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.087-.179.182-.077.357.101.174.449.741.964 1.2.662.59 1.221.773 1.394.86.173.087.275.072.376-.043.101-.116.433-.506.549-.68.116-.173.231-.144.39-.087s1.011.477 1.184.564.289.13.332.202c.043.073.043.419-.101.824z"/></svg>
                <span>Müşteriye Yaz</span>
            </a>

            <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" onsubmit="return confirm('#{{ $order->order_number }} numaralı siparişi kalıcı olarak silmek istediğinizden emin misiniz?')" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="h-9 px-3 rounded-lg bg-rose-brand-50 hover:bg-rose-brand-100 border border-rose-brand-200 text-rose-brand-700 text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                    <span>Siparişi Sil</span>
                </button>
            </form>
        </div>
    </div>

    @if (session('status'))
        <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('status') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">✕</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm font-medium">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- SOL KOLON: Ürünler, Kart Notu ve Atölye Kanıt Fotoğrafı --}}
        <div class="lg:col-span-8 space-y-6">
            {{-- Sipariş Kalemleri --}}
            <div class="bg-white rounded-xl border border-[#e5e9e4] shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-[#e5e9e4] bg-[#fbfcfb] flex items-center justify-between">
                    <h3 class="text-sm font-bold text-[#18201a]">Sipariş Edilen Çiçekler & Ürünler</h3>
                    <span class="text-xs font-semibold text-[#59645b]">{{ $order->items->count() }} Farklı Çeşit</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#f7f9f6] text-[#59645b] uppercase font-bold border-b border-[#e5e9e4]">
                            <tr>
                                <th class="py-3 px-4">Ürün</th>
                                <th class="py-3 px-4">Varyant / Boyut</th>
                                <th class="py-3 px-4 text-center">Adet</th>
                                <th class="py-3 px-4 text-right">Birim Fiyat</th>
                                <th class="py-3 px-4 text-right">Toplam</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f0f3ef]">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-3">
                                            @if($item->product_image_url)
                                                <img src="{{ $item->product_image_url }}" alt="{{ $item->product_name }}" class="w-12 h-12 object-cover rounded-lg border border-[#e5e9e4]">
                                            @else
                                                <div class="w-12 h-12 rounded-lg bg-[#f0f3ef] border border-[#e5e9e4] flex items-center justify-center text-brand-700 font-bold">
                                                    🌸
                                                </div>
                                            @endif
                                            <div>
                                                <p class="font-bold text-[#18201a] text-sm">{{ $item->product_name }}</p>
                                                @if($item->product)
                                                    <a href="{{ route('admin.products.edit', $item->product) }}" target="_blank" class="text-[11px] text-brand-700 hover:underline">
                                                        Katalogda İncele ↗
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-[#59645b]">
                                        {{ $item->variant_name ?: 'Standart Boyut' }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center font-bold text-[#18201a]">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="py-3.5 px-4 text-right text-[#59645b]">
                                        {{ number_format((float) $item->unit_price, 2, ',', '.') }} ₺
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-bold text-[#18201a]">
                                        {{ number_format((float) $item->line_total, 2, ',', '.') }} ₺
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Fiyat Hesap Özeti --}}
                <div class="p-5 bg-[#fcfdfc] border-t border-[#e5e9e4]">
                    <div class="max-w-xs ml-auto space-y-2 text-xs">
                        <div class="flex justify-between text-[#59645b]">
                            <span>Ara Toplam</span>
                            <span class="font-medium text-[#18201a]">{{ number_format((float) $order->subtotal, 2, ',', '.') }} ₺</span>
                        </div>
                        <div class="flex justify-between text-[#59645b]">
                            <span>Aksaray Bölge Teslimatı ({{ $order->deliveryRegion?->name ?? 'Merkez' }})</span>
                            <span class="font-medium text-[#18201a]">
                                {{ (float) $order->delivery_fee > 0 ? number_format((float) $order->delivery_fee, 2, ',', '.') . ' ₺' : 'Ücretsiz' }}
                            </span>
                        </div>
                        @if((float) $order->slot_fee > 0)
                            <div class="flex justify-between text-[#59645b]">
                                <span>Özel Saat Dilimi Farkı</span>
                                <span class="font-medium text-[#18201a]">{{ number_format((float) $order->slot_fee, 2, ',', '.') }} ₺</span>
                            </div>
                        @endif
                        <div class="pt-2 border-t border-[#e5e9e4] flex justify-between text-sm font-bold text-brand-800">
                            <span>Genel Toplam</span>
                            <span>{{ $order->formatted_total }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Çiçek Kart Notu & Gönderici Kartı --}}
            <div class="bg-white rounded-xl border border-[#e5e9e4] shadow-sm p-5">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-[#e5e9e4]">
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center font-bold">💌</span>
                        <div>
                            <h3 class="text-sm font-bold text-[#18201a]">Özel Çiçek Kart Notu</h3>
                            <p class="text-xs text-[#7d887f]">Çiçeğe eklenecek zarflı tebrik / duygu kartı</p>
                        </div>
                    </div>
                    @if($order->is_anonymous)
                        <span class="px-2.5 py-1 rounded-md bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold">
                            🔒 İSİMSİZ GÖNDERİCİ (Gizli)
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
                            İsim Açık: {{ $order->card_sender_name ?: $order->customer_name }}
                        </span>
                    @endif
                </div>

                @if($order->card_note)
                    <div class="p-4 rounded-xl bg-[#faf6ed] border border-[#e9dec9] text-[#422e1b] font-serif text-sm leading-relaxed italic relative">
                        <div class="text-2xl text-[#d4b994] font-serif absolute top-2 left-3 select-none">“</div>
                        <p class="pl-4 pr-2 pt-1">{{ $order->card_note }}</p>
                        <div class="text-right mt-3 font-sans text-xs font-semibold text-[#6e543e]">
                            — {{ $order->display_sender_name }}
                        </div>
                    </div>
                @else
                    <div class="p-4 rounded-lg bg-[#f7f9f6] border border-[#e5e9e4] text-xs text-[#7d887f] italic text-center">
                        Müşteri bu siparişe kart notu eklemedi.
                    </div>
                @endif
            </div>

            {{-- Atölye Çiçek Hazırlık Fotoğrafı --}}
            <div class="bg-white rounded-xl border border-[#e5e9e4] shadow-sm p-5">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-[#e5e9e4]">
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-sky-50 text-sky-700 flex items-center justify-center font-bold">📸</span>
                        <div>
                            <h3 class="text-sm font-bold text-[#18201a]">Atölye Hazırlık Fotoğrafı</h3>
                            <p class="text-xs text-[#7d887f]">Hazırlanan çiçeğin fotoğrafını sisteme kaydedin</p>
                        </div>
                    </div>
                    @if($order->proof_photo_path)
                        <span class="px-2.5 py-1 rounded-md bg-sky-50 border border-sky-200 text-sky-800 text-xs font-semibold">
                            Fotoğraf Yüklendi
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded-md bg-stone-100 text-stone-600 text-xs font-medium">
                            Henüz Çekilmedi
                        </span>
                    @endif
                </div>

                @if($order->proof_photo_path)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center mb-4">
                        <div>
                            <a href="{{ $order->proof_photo_url }}" target="_blank" class="block group relative overflow-hidden rounded-xl border border-[#e5e9e4]">
                                <img src="{{ $order->proof_photo_url }}" alt="Hazırlanan Çiçek" class="w-full h-56 object-cover group-hover:scale-105 transition duration-300">
                                <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white text-xs font-semibold">
                                    Büyük Boyutta Aç ↗
                                </div>
                            </a>
                        </div>
                        <div class="space-y-3">
                            <p class="text-xs text-[#59645b]">
                                Çiçeğin atölyede çekilmiş gerçek fotoğrafı sisteme kayıtlı. Müşteri takip ekranından görebilir veya aşağıdaki butonlarla WhatsApp bildirimi gönderebilirsiniz.
                            </p>
                            <div class="flex flex-wrap items-center gap-2">
                                <a
                                    href="{{ $order->whatsapp_photo_message_url }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="inline-flex items-center gap-1.5 h-8 px-3 rounded-lg bg-[#25D366] hover:bg-[#20ba5a] text-white text-xs font-bold transition shadow-xs"
                                    title="Müşteriye hazırlanan canlı çiçek fotoğrafını ve takip linkini gönder"
                                >
                                    <span>🌸 Fotoğrafı WhatsApp'la Gönder</span>
                                </a>
                                <a
                                    href="{{ $order->whatsapp_courier_message_url }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="inline-flex items-center gap-1.5 h-8 px-3 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition shadow-xs"
                                    title="Müşteriye çiçeğin kuryeye verildiği ve yola çıktığı bilgisini ilet"
                                >
                                    <span>🛵 Kuryede Bildir</span>
                                </a>
                                <a
                                    href="{{ $order->whatsapp_delivered_message_url }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="inline-flex items-center gap-1.5 h-8 px-3 rounded-lg bg-brand-800 hover:bg-brand-900 text-white text-xs font-bold transition shadow-xs"
                                    title="Müşteriye çiçeğin alıcıya teslim edildiği tebrik mesajını ilet"
                                >
                                    <span>✅ Teslim Edildi Bildir</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Yeni / Güncel Fotoğraf Yükleme Formu --}}
                <form action="{{ route('admin.orders.proof', $order) }}" method="POST" enctype="multipart/form-data" class="pt-3 border-t border-[#e5e9e4]">
                    @csrf
                    <label class="block text-xs font-semibold text-[#59645b] mb-2">
                        {{ $order->proof_photo_path ? 'Fotoğrafı Değiştir / Yenisini Yükle' : 'Hazırlanan Çiçeğin Fotoğrafını Yükle' }}
                    </label>
                    <div class="flex items-center gap-3">
                        <input
                            type="file"
                            name="proof_photo"
                            accept="image/jpeg,image/png,image/webp"
                            required
                            class="text-xs text-[#59645b] file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-800 hover:file:bg-brand-100 cursor-pointer"
                        >
                        <button type="submit" class="h-9 px-4 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold transition cursor-pointer">
                            Fotoğrafı Yükle
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- SAĞ KOLON: Durum Değiştirme, Teslimat & Müşteri Bilgileri --}}
        <div class="lg:col-span-4 space-y-6">
            {{-- Durum Güncelleme Formu --}}
            <div class="bg-white rounded-xl border border-[#e5e9e4] shadow-sm p-5">
                <h3 class="text-sm font-bold text-[#18201a] mb-3 pb-2 border-b border-[#e5e9e4] flex items-center justify-between">
                    <span>Sipariş Durumu</span>
                    <span class="w-2.5 h-2.5 rounded-full bg-brand-600"></span>
                </h3>

                <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="status" class="block text-xs font-semibold text-[#59645b] mb-1">Aşama / Durum</label>
                        <select
                            id="status"
                            name="status"
                            class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs font-semibold text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                        >
                            @foreach(\App\Enums\OrderStatus::cases() as $st)
                                <option value="{{ $st->value }}" {{ $order->status === $st ? 'selected' : '' }}>
                                    {{ $st->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="payment_status" class="block text-xs font-semibold text-[#59645b] mb-1">Ödeme Durumu</label>
                        <select
                            id="payment_status"
                            name="payment_status"
                            class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs font-semibold text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                        >
                            @foreach(\App\Enums\PaymentStatus::cases() as $ps)
                                <option value="{{ $ps->value }}" {{ $order->payment_status === $ps ? 'selected' : '' }}>
                                    {{ $ps->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="workshop_notes" class="block text-xs font-semibold text-[#59645b] mb-1">Atölye & Usta Notu</label>
                        <textarea
                            id="workshop_notes"
                            name="workshop_notes"
                            rows="2"
                            placeholder="Ustaya veya atölyeye özel talimat..."
                            class="w-full p-2.5 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                        >{{ old('workshop_notes', $order->workshop_notes) }}</textarea>
                    </div>

                    <div>
                        <label for="admin_notes" class="block text-xs font-semibold text-[#59645b] mb-1">Yönetici Dahili Notu</label>
                        <textarea
                            id="admin_notes"
                            name="admin_notes"
                            rows="2"
                            placeholder="Yalnızca adminlerin göreceği not..."
                            class="w-full p-2.5 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                        >{{ old('admin_notes', $order->admin_notes) }}</textarea>
                    </div>

                    <button
                        type="submit"
                        class="w-full h-10 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition flex items-center justify-center gap-1.5 cursor-pointer shadow-sm"
                    >
                        <span>Durumu & Notları Kaydet</span>
                    </button>
                </form>
            </div>

            {{-- Teslimat ve Aksaray Detayları --}}
            <div class="bg-white rounded-xl border border-[#e5e9e4] shadow-sm p-5 space-y-3">
                <h3 class="text-sm font-bold text-[#18201a] pb-2 border-b border-[#e5e9e4]">
                    Teslimat & Kurye Bilgileri
                </h3>

                <div class="space-y-2 text-xs">
                    <div>
                        <span class="text-[#7d887f] block">Teslimat Zamanı:</span>
                        <p class="font-bold text-[#18201a]">
                            {{ \Carbon\Carbon::parse($order->delivery_date)->format('d.m.Y') }}
                            <span class="text-brand-700 font-semibold">({{ $order->deliveryTimeSlot?->name_label ?? $order->delivery_time_slot }})</span>
                        </p>
                    </div>

                    <div>
                        <span class="text-[#7d887f] block">Bölge & İlçe:</span>
                        <p class="font-semibold text-[#18201a]">
                            {{ $order->deliveryRegion?->name ?? 'Aksaray Merkez' }} / {{ $order->delivery_city }}
                        </p>
                    </div>

                    <div>
                        <span class="text-[#7d887f] block">Alıcı:</span>
                        <p class="font-bold text-[#18201a]">{{ $order->recipient_name }}</p>
                        <div class="flex items-center gap-2 mt-1">
                            <a href="tel:{{ $order->recipient_phone }}" class="text-brand-700 font-semibold hover:underline flex items-center gap-1">
                                📞 {{ $order->recipient_phone }}
                            </a>
                            @php
                                $cleanRecPhone = preg_replace('/\D/', '', $order->recipient_phone);
                                if (!str_starts_with($cleanRecPhone, '90') && strlen($cleanRecPhone) === 10) {
                                    $cleanRecPhone = '90' . $cleanRecPhone;
                                }
                            @endphp
                            <a href="https://wa.me/{{ \App\Support\Telefon::wa($cleanRecPhone) }}" target="_blank" class="text-emerald-700 text-[11px] font-bold hover:underline">
                                (WhatsApp)
                            </a>
                        </div>
                    </div>

                    <div>
                        <span class="text-[#7d887f] block">Teslimat Adresi:</span>
                        <p class="font-medium text-[#18201a] bg-[#f7f9f6] p-2.5 rounded-lg border border-[#e5e9e4] mt-1 leading-relaxed">
                            {{ $order->delivery_address }}
                        </p>
                    </div>

                    @if($order->delivery_building_no || $order->delivery_notes)
                        <div>
                            <span class="text-[#7d887f] block">Bina No / Adres Tarifi:</span>
                            <p class="text-[#18201a] italic mt-0.5">
                                {{ $order->delivery_building_no }} {{ $order->delivery_notes }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Sipariş Veren Müşteri Bilgileri --}}
            <div class="bg-white rounded-xl border border-[#e5e9e4] shadow-sm p-5 space-y-3">
                <h3 class="text-sm font-bold text-[#18201a] pb-2 border-b border-[#e5e9e4]">
                    Siparişi Veren Müşteri
                </h3>

                <div class="space-y-2 text-xs">
                    <div>
                        <span class="text-[#7d887f] block">Ad Soyad:</span>
                        <p class="font-bold text-[#18201a]">{{ $order->customer_name }}</p>
                    </div>

                    <div>
                        <span class="text-[#7d887f] block">Telefon:</span>
                        <div class="flex items-center gap-2">
                            <a href="tel:{{ $order->customer_phone }}" class="text-brand-700 font-semibold hover:underline">
                                {{ $order->customer_phone }}
                            </a>
                        </div>
                    </div>

                    <div>
                        <span class="text-[#7d887f] block">E-Posta:</span>
                        <p class="text-[#59645b]">{{ $order->customer_email ?: 'Belirtilmedi (Misafir)' }}</p>
                    </div>

                    <div>
                        <span class="text-[#7d887f] block">Üyelik Tipi:</span>
                        <p class="text-[#59645b]">
                            @if($order->user_id)
                                <span class="text-emerald-700 font-semibold">✓ Kayıtlı Müşteri (#{{ $order->user_id }})</span>
                            @else
                                <span class="text-stone-600">Misafir Alışveriş (Üyeliksiz)</span>
                            @endif
                        </p>
                    </div>

                    <div class="pt-2 border-t border-[#e5e9e4]">
                        <span class="text-[#7d887f] block">Ödeme Yöntemi:</span>
                        <p class="font-bold text-[#18201a] mt-0.5">
                            {{ $order->payment_method->label() }}
                        </p>
                        <p class="text-[11px] text-[#59645b] mt-0.5">
                            Durum: <span class="font-semibold {{ $order->payment_status === \App\Enums\PaymentStatus::Paid ? 'text-emerald-700' : 'text-amber-700' }}">{{ $order->payment_status->label() }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
