@extends('layouts.storefront')

@section('title', 'Sepetim — ' . ($siteSettings['site_name'] ?? 'Deste Çiçekçilik'))

@section('content')
    <div
        class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12"
        x-data="{
            noteContent: '{{ addslashes($cardNote ?? '') }}',
            senderName: '{{ addslashes($senderName ?? '') }}',
            isAnonymous: {{ $isAnonymous ? 'true' : 'false' }},
            activeNoteTab: 'Aşk & Sevgiliye',
            setTemplate(text) {
                this.noteContent = text;
            },
            openAiModal: false,
            aiCategory: 'romantik',
            aiTone: 'samimi',
            aiRecipient: '',
            aiLoading: false,
            aiGeneratedNote: '',
            aiAlternatives: [],
            async generateAiNote() {
                this.aiLoading = true;
                try {
                    const res = await fetch('{{ route('api.card_notes.generate') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            category: this.aiCategory,
                            tone: this.aiTone,
                            recipient_name: this.aiRecipient
                        })
                    });
                    const data = await res.json();
                    if (data.success) {
                        this.aiGeneratedNote = data.note;
                        this.aiAlternatives = data.alternatives || [];
                    }
                } catch (e) {
                    console.error('AI not uretme hatasi', e);
                } finally {
                    this.aiLoading = false;
                }
            },
            useAiNote(text) {
                this.noteContent = text;
                this.openAiModal = false;
            }
        }"
    >
        {{-- Ekmek Kırıntısı --}}
        <nav class="flex items-center gap-2 text-xs text-muted mb-6">
            <a href="{{ route('home') }}" class="hover:text-ink transition">Ana Sayfa</a>
            <span>/</span>
            <span class="text-ink font-semibold">Alışveriş Sepeti</span>
        </nav>

        <h1 class="text-2xl sm:text-3xl font-extrabold text-brand-900 tracking-tight mb-8">
            Alışveriş Sepetim
            @if(count($items) > 0)
                <span class="text-sm font-semibold text-muted">({{ count($items) }} ürün)</span>
            @endif
        </h1>

        @if(count($items) === 0)
            {{-- Boş Sepet Durumu --}}
            <div class="bg-surface rounded-3xl border border-line p-10 sm:p-16 text-center max-w-xl mx-auto space-y-4">
                <div class="w-16 h-16 rounded-full bg-brand-50 text-brand-700 flex items-center justify-center mx-auto">
                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25c-.669 0-1.189-.578-1.119-1.243l1.263-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/></svg>
                </div>
                <h2 class="text-xl font-bold text-ink">Sepetinizde Henüz Çiçek Yok</h2>
                <p class="text-sm text-muted leading-relaxed max-w-sm mx-auto">
                    Aksaray içi aynı gün teslimata hazır taze gül buketlerimize ve tasarım aranjmanlarımıza göz atabilirsiniz.
                </p>
                <div class="pt-2">
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex items-center gap-2 px-6 h-12 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition shadow-sm"
                    >
                        <span>Taze Çiçekleri İncele</span>
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                {{-- Sol Kolon: Çiçekler & Duygusal Kart Notu --}}
                <div class="lg:col-span-7 space-y-6">
                    {{-- Sepetteki Ürünler Listesi --}}
                    <div class="bg-white rounded-2xl border border-line divide-y divide-line overflow-hidden shadow-xs">
                        <div class="p-4 bg-surface flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-brand-900">Seçilen Çiçekler</span>
                            <form method="POST" action="{{ route('cart.clear') }}" onsubmit="return confirm('Sepetinizi temizlemek istediğinizden emin misiniz?')">
                                @csrf
                                <button type="submit" class="text-xs text-muted hover:text-rose-brand-600 font-semibold cursor-pointer transition">
                                    Sepeti Temizle
                                </button>
                            </form>
                        </div>

                        @foreach($items as $key => $item)
                            <div class="p-4 sm:p-5 flex items-start gap-4">
                                {{-- Çiçek Fotoğrafı --}}
                                <a href="{{ route('catalog.product', $item['slug']) }}" class="w-20 h-20 rounded-xl bg-surface border border-line overflow-hidden shrink-0">
                                    <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                                </a>

                                {{-- Çiçek Bilgileri --}}
                                <div class="flex-1 min-w-0 space-y-1">
                                    <p class="text-[11px] font-semibold uppercase text-muted tracking-wider">{{ $item['category_name'] }}</p>
                                    <h3 class="text-sm sm:text-base font-bold text-ink truncate">
                                        <a href="{{ route('catalog.product', $item['slug']) }}" class="hover:text-brand-700 transition">
                                            {{ $item['name'] }}
                                        </a>
                                    </h3>
                                    @if(!empty($item['variant_name']))
                                        <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-brand-50 text-brand-700">
                                            {{ $item['variant_name'] }}
                                        </span>
                                    @endif

                                    <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
                                        {{-- Adet Artır / Azalt --}}
                                        <div class="flex items-center border border-line rounded-lg bg-surface h-8 overflow-hidden">
                                            <form method="POST" action="{{ route('cart.update', $key) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="quantity" value="{{ $item['quantity'] - 1 }}">
                                                <button type="submit" class="w-7 h-full flex items-center justify-center text-ink hover:bg-white font-bold text-sm cursor-pointer">−</button>
                                            </form>
                                            <span class="w-8 text-center text-xs font-bold text-ink">{{ $item['quantity'] }}</span>
                                            <form method="POST" action="{{ route('cart.update', $key) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="quantity" value="{{ $item['quantity'] + 1 }}">
                                                <button type="submit" class="w-7 h-full flex items-center justify-center text-ink hover:bg-white font-bold text-sm cursor-pointer">+</button>
                                            </form>
                                        </div>

                                        {{-- Fiyat & Sil --}}
                                        <div class="flex items-center gap-3">
                                            <span class="text-sm sm:text-base font-extrabold text-brand-900">
                                                {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }} ₺
                                            </span>

                                            <form method="POST" action="{{ route('cart.destroy', $key) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1 rounded text-muted hover:text-rose-brand-600 hover:bg-rose-brand-50 cursor-pointer transition" title="Kaldır">
                                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Çiçek Kart Notu Modülü (FeatureFlag 'card_notes') --}}
                    @if(!isset($featureFlags['card_notes']) || $featureFlags['card_notes'])
                        <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 space-y-4 shadow-xs">
                            <div class="flex items-start justify-between gap-3 border-b border-line pb-3">
                                <div>
                                    <h3 class="text-sm font-bold text-brand-900 flex items-center gap-2">
                                        <svg class="w-4 h-4 text-leaf-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"/></svg>
                                        <span>Duygusal Çiçek Kart Notu (Ücretsiz)</span>
                                    </h3>
                                    <p class="text-xs text-muted mt-0.5">
                                        Çiçeğinizin yanına iliştirilecek özel notu yazabilir veya hazır duygusal şablonlardan seçebilirsiniz.
                                    </p>
                                </div>
                            </div>

                            {{-- Şablon Not Kategorileri --}}
                            @if($cardNoteTemplates->count() > 0)
                                <div class="space-y-2">
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-muted">Hazır Şablonlardan Seçin:</label>
                                    <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-xs">
                                        @foreach($cardNoteTemplates->keys() as $categoryName)
                                            <button
                                                type="button"
                                                @click="activeNoteTab = '{{ addslashes($categoryName) }}'"
                                                :class="activeNoteTab === '{{ addslashes($categoryName) }}' ? 'bg-brand-600 text-white' : 'bg-surface hover:bg-line text-ink border border-line'"
                                                class="px-3 py-1.5 rounded-lg font-semibold shrink-0 transition cursor-pointer"
                                            >
                                                {{ $categoryName }}
                                            </button>
                                        @endforeach
                                    </div>

                                    {{-- Şablon Kart Notları Grid'i --}}
                                    @foreach($cardNoteTemplates as $categoryName => $templateList)
                                        <div x-show="activeNoteTab === '{{ addslashes($categoryName) }}'" class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1">
                                            @foreach($templateList as $t)
                                                <button
                                                    type="button"
                                                    @click="setTemplate('{{ addslashes($t->content) }}')"
                                                    class="p-2.5 rounded-xl border border-line hover:border-brand-600/40 bg-surface hover:bg-white text-left transition cursor-pointer text-xs"
                                                >
                                                    <p class="font-bold text-brand-900 truncate">{{ $t->title }}</p>
                                                    <p class="text-muted line-clamp-2 mt-0.5 leading-relaxed">{{ $t->content }}</p>
                                                </button>
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Not Giriş Formu --}}
                            <form method="POST" action="{{ route('cart.note') }}" class="space-y-3 pt-2">
                                @csrf
                                <div>
                                    <div class="flex items-center justify-between mb-1.5">
                                        <label for="card_note" class="block text-xs font-semibold text-ink">
                                            Kart Üzerine Yazılacak Mesajınız
                                        </label>
                                        @if(\App\Models\FeatureFlag::enabled('ai_card_note', true))
                                            <button
                                                type="button"
                                                @click="openAiModal = true; if (!aiGeneratedNote) generateAiNote();"
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-purple-50 hover:bg-purple-100 text-purple-700 border border-purple-200 text-xs font-bold transition cursor-pointer"
                                            >
                                                <span>✨ AI ile Not Yazdır</span>
                                            </button>
                                        @endif
                                    </div>
                                    <textarea
                                        id="card_note"
                                        name="card_note"
                                        x-model="noteContent"
                                        rows="3"
                                        maxlength="500"
                                        placeholder="Sevdiklerinize hislerinizi anlatan özel bir not yazın..."
                                        class="w-full p-3 rounded-xl border border-line bg-surface text-sm text-ink placeholder:text-muted focus:bg-white focus:border-brand-600 focus:ring-brand-600 transition"
                                    ></textarea>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-center">
                                    <div>
                                        <label for="card_sender_name" class="block text-xs font-semibold text-ink mb-1">Kartta Görünecek İsim</label>
                                        <input
                                            type="text"
                                            id="card_sender_name"
                                            name="sender_name"
                                            x-model="senderName"
                                            placeholder="Örn: Yunus, Bir Dost..."
                                            class="w-full h-10 px-3 rounded-lg border border-line text-xs text-ink focus:border-brand-600 focus:ring-brand-600"
                                        >
                                    </div>

                                    <div class="sm:pt-5">
                                        <label class="inline-flex items-center gap-2 cursor-pointer">
                                            <input
                                                type="checkbox"
                                                name="is_anonymous"
                                                value="1"
                                                x-model="isAnonymous"
                                                class="rounded border-line text-brand-600 focus:ring-brand-600"
                                            >
                                            <span class="text-xs font-semibold text-ink">
                                                İsmim kartta yazmasın (İsimsiz Gönderim)
                                            </span>
                                        </label>
                                    </div>
                                </div>

                                <div class="flex justify-end pt-1">
                                    <button
                                        type="submit"
                                        class="px-4 py-2 rounded-lg bg-surface hover:bg-brand-50 border border-line hover:border-brand-600/40 text-brand-900 text-xs font-bold transition cursor-pointer"
                                    >
                                        Notu Kaydet
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>

                {{-- Sağ Kolon: Aksaray Teslimat Motoru & Sipariş Özeti --}}
                <div class="lg:col-span-5 space-y-6">
                    {{-- Aksaray Teslimat Motoru --}}
                    <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 space-y-4 shadow-xs">
                        <div class="border-b border-line pb-3">
                            <h3 class="text-sm font-bold text-brand-900 flex items-center gap-2">
                                <svg class="w-4 h-4 text-leaf-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10a6 6 0 1 1 12 0c0 4.314-6 10-6 10Z"/><circle cx="12" cy="11" r="2"/></svg>
                                <span>Aksaray Teslimat Bilgileri</span>
                            </h3>
                            <p class="text-xs text-muted mt-0.5">Teslimat tarihi, bölge ve saat aralığını belirleyin</p>
                        </div>

                        <form method="POST" action="{{ route('cart.delivery') }}" class="space-y-4" id="deliveryForm">
                            @csrf

                            {{-- Teslimat Tarihi --}}
                            <div>
                                <label for="delivery_date" class="block text-xs font-semibold text-ink mb-1.5">
                                    Teslimat Günü *
                                </label>
                                <input
                                    type="date"
                                    id="delivery_date"
                                    name="delivery_date"
                                    value="{{ $deliveryDate }}"
                                    min="{{ date('Y-m-d') }}"
                                    onchange="document.getElementById('deliveryForm').submit()"
                                    required
                                    class="w-full h-11 px-3 rounded-xl border border-line text-xs font-semibold text-ink focus:border-brand-600 focus:ring-brand-600"
                                >
                            </div>

                            {{-- Teslimat Bölgesi --}}
                            <div>
                                <label for="delivery_region_id" class="block text-xs font-semibold text-ink mb-1.5">
                                    Aksaray Teslimat Bölgesi / İlçe *
                                </label>
                                <select
                                    id="delivery_region_id"
                                    name="delivery_region_id"
                                    onchange="document.getElementById('deliveryForm').submit()"
                                    class="w-full h-11 px-3 rounded-xl border border-line text-xs font-semibold text-ink focus:border-brand-600 focus:ring-brand-600"
                                >
                                    @foreach($regions as $region)
                                        <option value="{{ $region->id }}" {{ ($selectedRegion?->id === $region->id) ? 'selected' : '' }}>
                                            {{ $region->name }} ({{ $region->fee == 0 ? 'Ücretsiz Teslimat' : number_format($region->fee, 0, ',', '.') . ' ₺' }})
                                            @if($region->estimated_delivery_time) — {{ $region->estimated_delivery_time }} @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Teslimat Saat Dilimi --}}
                            <div>
                                <label for="delivery_time_slot_id" class="block text-xs font-semibold text-ink mb-1.5">
                                    Teslimat Saat Dilimi *
                                </label>
                                <select
                                    id="delivery_time_slot_id"
                                    name="delivery_time_slot_id"
                                    onchange="document.getElementById('deliveryForm').submit()"
                                    class="w-full h-11 px-3 rounded-xl border border-line text-xs font-semibold text-ink focus:border-brand-600 focus:ring-brand-600"
                                >
                                    @foreach($slots as $slot)
                                        <option value="{{ $slot->id }}" {{ ($selectedSlot?->id === $slot->id) ? 'selected' : '' }}>
                                            {{ $slot->title }} ({{ $slot->start_time }} - {{ $slot->end_time }})
                                            @if($slot->extra_fee > 0)
                                                — +{{ number_format($slot->extra_fee, 0, ',', '.') }} ₺
                                            @endif
                                            @if($slot->is_vip) [VIP Randevu] @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </form>
                    </div>

                    {{-- Fiyat ve Sipariş Özeti --}}
                    <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 space-y-4 shadow-xs">
                        <h3 class="text-sm font-bold text-brand-900 border-b border-line pb-3">Sipariş Özeti</h3>

                        <div class="space-y-2.5 text-xs text-ink/80">
                            <div class="flex items-center justify-between">
                                <span>Çiçek(ler) Ara Toplamı</span>
                                <span class="font-bold text-ink">{{ number_format($subtotal, 2, ',', '.') }} ₺</span>
                            </div>

                            <div class="flex items-center justify-between">
                                <span>Bölge Teslimat Ücreti ({{ $selectedRegion?->name ?? 'Aksaray' }})</span>
                                @if($deliveryFee == 0)
                                    <span class="font-bold text-brand-700">Ücretsiz</span>
                                @else
                                    <span class="font-bold text-ink">{{ number_format($deliveryFee, 2, ',', '.') }} ₺</span>
                                @endif
                            </div>

                            @if($timeSlotFee > 0)
                                <div class="flex items-center justify-between">
                                    <span>Saat Dilimi Ek Ücreti ({{ $selectedSlot?->title }})</span>
                                    <span class="font-bold text-ink">+{{ number_format($timeSlotFee, 2, ',', '.') }} ₺</span>
                                </div>
                            @endif

                            <div class="pt-3 border-t border-line flex items-baseline justify-between text-base">
                                <span class="font-bold text-brand-900">Genel Toplam</span>
                                <span class="text-xl sm:text-2xl font-extrabold text-brand-900">
                                    {{ number_format($total, 2, ',', '.') }} <span class="text-xs font-semibold">₺</span>
                                </span>
                            </div>
                        </div>

                        {{-- Minimum Sepet Tutarı Uyarısı --}}
                        @if(! $meetsMinOrder)
                            <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
                                <strong>Min. Sipariş Tutarı:</strong> Aksaray içi teslimatlarda minimum sepet tutarı <strong>{{ number_format($minOrder, 0, ',', '.') }} ₺</strong>'dir. Siparişi tamamlamak için sepetinize çiçek ekleyiniz.
                            </div>
                        @endif

                        {{-- Siparişi Tamamla Butonu --}}
                        <div class="pt-2">
                            @if($meetsMinOrder)
                                <a
                                    href="{{ route('checkout.index') }}"
                                    class="w-full h-13 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 cursor-pointer"
                                >
                                    <span>Siparişi Tamamla (Adres &amp; Ödeme)</span>
                                    <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                                </a>
                            @else
                                <button
                                    type="button"
                                    disabled
                                    class="w-full h-13 rounded-2xl bg-gray-200 text-gray-500 font-bold text-sm cursor-not-allowed flex items-center justify-center"
                                >
                                    Minimum Sepet Tutarı Sağlanmadı
                                </button>
                            @endif
                        </div>

                        {{-- Güven Rozetleri --}}
                        <div class="pt-2 space-y-2 text-[11px] text-muted border-t border-line">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-leaf-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                <span>Teslimat öncesi çiçeğin fotoğrafı WhatsApp ile teyit edilir.</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-leaf-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                <span>Aksaray merkez ve ilçelerine doğrudan kendi kuryemizle.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- AI KART NOTU MODAL PENCERESİ --}}
        @if(\App\Models\FeatureFlag::enabled('ai_card_note', true))
            <div
                x-show="openAiModal"
                x-cloak
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs"
                @keydown.escape.window="openAiModal = false"
            >
                <div
                    @click.away="openAiModal = false"
                    class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-5 shadow-2xl border border-line max-h-[90vh] overflow-y-auto"
                >
                    <div class="flex items-center justify-between border-b border-line pb-3">
                        <div class="flex items-center gap-2">
                            <span class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center text-sm font-bold">✨</span>
                            <div>
                                <h3 class="text-sm font-bold text-ink">AI Çiçek Kart Notu Asistanı</h3>
                                <p class="text-[11px] text-muted">Doğal ve samimi Türkçe çiçekçi edebiyatı</p>
                            </div>
                        </div>
                        <button type="button" @click="openAiModal = false" class="text-muted hover:text-ink text-sm font-bold">✕</button>
                    </div>

                    {{-- Ayarlar: Kategori, Ton, İsim --}}
                    <div class="space-y-3">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-ink mb-1">Duygu / Tema</label>
                                <select x-model="aiCategory" @change="generateAiNote()" class="w-full h-10 px-2.5 rounded-xl border border-line text-xs font-medium text-ink focus:border-purple-600 focus:ring-purple-600">
                                    <option value="romantik">🌹 Aşk & Sevgiliye</option>
                                    <option value="dogum_gunu">🎂 Doğum Günü</option>
                                    <option value="ozur">🕊️ Özür Dilerim</option>
                                    <option value="tebrik">🎉 Tebrik & Yeni İş</option>
                                    <option value="anne_baba">💐 Anneye / Babaya</option>
                                    <option value="gecmis_olsun">🌿 Geçmiş Olsun</option>
                                    <option value="tesekkur">🤍 Teşekkür Ederim</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-ink mb-1">Hitap & Ton</label>
                                <select x-model="aiTone" @change="generateAiNote()" class="w-full h-10 px-2.5 rounded-xl border border-line text-xs font-medium text-ink focus:border-purple-600 focus:ring-purple-600">
                                    <option value="samimi">Sıcak & Samimi</option>
                                    <option value="siirsel">Şiirsel & Duygusal</option>
                                    <option value="kisa">Kısa & Öz</option>
                                    <option value="resmi">Saygılı & Resmi</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-ink mb-1">Alıcı İsmi (Opsiyonel)</label>
                            <input
                                type="text"
                                x-model="aiRecipient"
                                placeholder="Örn: Ayşe, Sevgilim..."
                                class="w-full h-10 px-3 rounded-xl border border-line text-xs font-medium text-ink focus:border-purple-600 focus:ring-purple-600"
                            >
                        </div>

                        <button
                            type="button"
                            @click="generateAiNote()"
                            :disabled="aiLoading"
                            class="w-full h-10 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs shadow-sm transition flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50"
                        >
                            <span x-show="!aiLoading">✨ Yeniden Not Üret</span>
                            <span x-show="aiLoading">Hazırlanıyor...</span>
                        </button>
                    </div>

                    {{-- Üretilen Ana Not --}}
                    <div x-show="aiGeneratedNote" class="space-y-3 pt-2">
                        <div class="p-4 rounded-2xl bg-purple-50/60 border border-purple-200 text-purple-950 font-serif italic text-sm leading-relaxed text-center relative">
                            "<span x-text="aiGeneratedNote"></span>"
                        </div>

                        <button
                            type="button"
                            @click="useAiNote(aiGeneratedNote)"
                            class="w-full h-11 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md transition cursor-pointer flex items-center justify-center gap-2"
                        >
                            <span>✓ Bu Notu Karta Ekle</span>
                        </button>

                        {{-- Alternatifler --}}
                        <div x-show="aiAlternatives.length > 0" class="pt-2 space-y-2">
                            <span class="text-[11px] font-bold text-muted uppercase tracking-wider block">Farklı Alternatifler:</span>
                            <div class="space-y-1.5">
                                <template x-for="(alt, idx) in aiAlternatives" :key="idx">
                                    <div
                                        @click="useAiNote(alt)"
                                        class="p-2.5 rounded-xl border border-line hover:border-purple-300 hover:bg-purple-50/30 text-xs text-ink cursor-pointer transition flex items-center justify-between gap-2"
                                    >
                                        <p class="font-serif italic truncate" x-text="'&ldquo;' + alt + '&rdquo;'"></p>
                                        <span class="text-[10px] text-purple-700 font-bold shrink-0">Seç ↗</span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
