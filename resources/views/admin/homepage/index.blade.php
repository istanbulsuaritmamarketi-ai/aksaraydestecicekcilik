@extends('layouts.admin')

@section('title', 'Ana Sayfa & Banner Yönetimi — Yönetim Paneli')
@section('page_title', 'Ana Sayfa & Banner Yönetimi')

@section('header_actions')
    <button
        type="submit"
        form="homepage-form"
        class="h-9 px-4 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer"
    >
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
        <span>Ana Sayfayı Kaydet</span>
    </button>
@endsection

@section('content')
    @php
        $initialTab = request()->query('tab', 'bento');
        if (! in_array($initialTab, ['bento', 'strip', 'sections', 'faqs'], true)) {
            $initialTab = 'bento';
        }
        $bento = $config['bento'];
        $stripCards = $config['strip_cards'];
        $sections = $config['sections'];
        $faqs = $config['faqs'];

        $bentoSlots = [
            ['key' => 'main', 'label' => '1. Sol Büyük Ana Banner (~%63 Genişlik)', 'has_button' => true],
            ['key' => 'side_top', 'label' => '2. Sağ Üst Kampanya Kartı (~%37)', 'has_button' => false],
            ['key' => 'side_bottom', 'label' => '3. Sağ Alt Kampanya Kartı (~%37)', 'has_button' => false],
        ];
    @endphp

    <script>
        window.__homepageFaqs = @json($faqs);
        window.homepageManager = function () {
            return {
                activeTab: @js($initialTab),
                faqs: Array.isArray(window.__homepageFaqs) ? window.__homepageFaqs : [],
                addFaq() {
                    this.faqs.push({ q: '', a: '' });
                },
                removeFaq(index) {
                    this.faqs.splice(index, 1);
                },
            };
        };
    </script>

    <form
        id="homepage-form"
        method="POST"
        action="{{ route('admin.homepage.store') }}"
        enctype="multipart/form-data"
        x-data="homepageManager()"
        class="space-y-6 max-w-6xl"
    >
        @csrf
        <input type="hidden" name="active_tab" :value="activeTab">

        {{-- Sekme Seçici --}}
        <div class="bg-white rounded-xl border border-[#e5e9e4] p-2 flex flex-wrap gap-2">
            <button type="button" @click="activeTab = 'bento'" :class="activeTab === 'bento' ? 'bg-brand-600 text-white' : 'text-[#18201a] hover:bg-[#f7f9f6]'" class="px-4 py-2 rounded-lg text-xs font-bold transition cursor-pointer">
                1. Üst Bento Banner (3 Kart)
            </button>
            <button type="button" @click="activeTab = 'strip'" :class="activeTab === 'strip' ? 'bg-brand-600 text-white' : 'text-[#18201a] hover:bg-[#f7f9f6]'" class="px-4 py-2 rounded-lg text-xs font-bold transition cursor-pointer">
                2. Alt 3'lü Fırsat / Kategori Şeridi
            </button>
            <button type="button" @click="activeTab = 'sections'" :class="activeTab === 'sections' ? 'bg-brand-600 text-white' : 'text-[#18201a] hover:bg-[#f7f9f6]'" class="px-4 py-2 rounded-lg text-xs font-bold transition cursor-pointer">
                3. Vitrin Bölümleri &amp; Karuseller
            </button>
            <button type="button" @click="activeTab = 'faqs'" :class="activeTab === 'faqs' ? 'bg-brand-600 text-white' : 'text-[#18201a] hover:bg-[#f7f9f6]'" class="px-4 py-2 rounded-lg text-xs font-bold transition cursor-pointer">
                4. SSS (Sıkça Sorulan Sorular) &amp; SEO Metni
            </button>
        </div>

        {{-- ===================== SEKME 1: BENTO BANNER ===================== --}}
        <div x-show="activeTab === 'bento'" class="space-y-5">
            <div class="bg-[#fafbfa] rounded-xl border border-[#e5e9e4] p-4 text-xs text-[#3b463d]">
                <strong>Bento Düzeni:</strong> Masaüstünde sol tarafta büyük ana banner, sağ tarafta üst üste 2 promosyon kartı görünür. Hazır yazılı banner görseli (Canva vb.) yüklerseniz <em>"Yazı &amp; buton katmanını göster"</em> işaretini kaldırabilirsiniz.
            </div>

            @foreach($bentoSlots as $slotMeta)
                @php
                    $k = $slotMeta['key'];
                    $item = $bento[$k];
                @endphp
                <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4">
                    <div class="border-b border-[#e5e9e4] pb-3 flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-sm font-bold text-[#18201a]">{{ $slotMeta['label'] }}</h3>
                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-[#18201a] cursor-pointer">
                            <input
                                type="checkbox"
                                name="bento[{{ $k }}][show_overlay]"
                                value="1"
                                @checked($item['show_overlay'] ?? true)
                                class="rounded border-[#c2cbbe] text-brand-600 focus:ring-brand-500"
                            >
                            <span>Görsel üzerinde başlık &amp; yazı katmanını göster</span>
                        </label>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1">Üst Rozet</label>
                            <input
                                type="text"
                                name="bento[{{ $k }}][badge]"
                                value="{{ old("bento.{$k}.badge", $item['badge'] ?? '') }}"
                                class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a]"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1">Başlık</label>
                            <input
                                type="text"
                                name="bento[{{ $k }}][title]"
                                value="{{ old("bento.{$k}.title", $item['title'] ?? '') }}"
                                class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-sm font-semibold text-[#18201a]"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1">Renk Teması</label>
                            <select
                                name="bento[{{ $k }}][theme]"
                                class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a]"
                            >
                                @foreach($themes as $tKey => $tData)
                                    <option value="{{ $tKey }}" @selected(($item['theme'] ?? 'emerald') === $tKey)>{{ $tData['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1">Alt Açıklama</label>
                            <input
                                type="text"
                                name="bento[{{ $k }}][subtitle]"
                                value="{{ old("bento.{$k}.subtitle", $item['subtitle'] ?? '') }}"
                                class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a]"
                            >
                        </div>

                        @if($slotMeta['has_button'])
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1">Buton Yazısı</label>
                                    <input
                                        type="text"
                                        name="bento[main][button_text]"
                                        value="{{ old('bento.main.button_text', $item['button_text'] ?? 'Çiçekleri İncele') }}"
                                        class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a]"
                                    >
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1">Tıklama Linki</label>
                                    <input
                                        type="text"
                                        name="bento[main][button_url]"
                                        value="{{ old('bento.main.button_url', $item['button_url'] ?? '/tum-urunler') }}"
                                        placeholder="/tum-urunler"
                                        class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] font-mono text-xs text-[#18201a]"
                                    >
                                </div>
                            </div>
                        @else
                            <div>
                                <label class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1">Tıklama Linki (URL)</label>
                                <input
                                    type="text"
                                    name="bento[{{ $k }}][url]"
                                    value="{{ old("bento.{$k}.url", $item['url'] ?? '') }}"
                                    placeholder="/tum-urunler veya /kategori/orkideler"
                                    class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] font-mono text-xs text-[#18201a]"
                                >
                            </div>
                        @endif
                    </div>

                    {{-- Görsel Yükleme --}}
                    <div class="pt-3 border-t border-[#eef1ed] flex flex-col sm:flex-row sm:items-center gap-4">
                        @if(!empty($item['image']))
                            <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $k }}" class="w-28 h-16 rounded-lg object-cover border border-[#e5e9e4] shrink-0">
                        @endif
                        <div class="space-y-1.5 flex-1">
                            <label class="block text-xs font-semibold text-[#59645b]">Banner Görseli (Boş bırakılırsa vitrindeki çiçek fotoğrafı otomatik kullanılır)</label>
                            <input
                                type="file"
                                name="bento_image_{{ $k }}"
                                accept="image/*"
                                class="block w-full text-xs text-[#59645b] file:mr-3 file:py-1.5 file:px-3 rounded-lg file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 cursor-pointer"
                            >
                            @if(!empty($item['image']))
                                <label class="inline-flex items-center gap-1.5 text-xs text-rose-brand-600 font-semibold cursor-pointer">
                                    <input type="checkbox" name="remove_bento_image_{{ $k }}" value="1" class="rounded text-rose-600">
                                    <span>Mevcut görseli kaldır</span>
                                </label>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ===================== SEKME 2: 3'LÜ ALT ŞERİT KARTLARI ===================== --}}
        <div x-show="activeTab === 'strip'" x-cloak class="space-y-5">
            <div class="bg-[#fafbfa] rounded-xl border border-[#e5e9e4] p-4 text-xs text-[#3b463d]">
                Bento bannerın hemen altında yer alan 3 yan yana yatay kategori/fırsat kartıdır. Başlık veya link boş bırakılırsa aktif ilk 3 kategoriden otomatik doldurulur.
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                @foreach($stripCards as $idx => $card)
                    <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 space-y-3.5">
                        <h3 class="text-sm font-bold text-[#18201a] border-b border-[#e5e9e4] pb-2">{{ $idx + 1 }}. Şerit Kartı</h3>

                        <div>
                            <label class="block text-[11px] font-bold uppercase text-[#59645b] mb-1">Üst Küçük Etiket</label>
                            <input type="text" name="strip[{{ $idx }}][badge]" value="{{ old("strip.{$idx}.badge", $card['badge'] ?? '') }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-[#59645b] mb-1">Başlık</label>
                            <input type="text" name="strip[{{ $idx }}][title]" value="{{ old("strip.{$idx}.title", $card['title'] ?? '') }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-sm font-semibold text-[#18201a]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-[#59645b] mb-1">Kısa Açıklama</label>
                            <input type="text" name="strip[{{ $idx }}][subtitle]" value="{{ old("strip.{$idx}.subtitle", $card['subtitle'] ?? '') }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-[#59645b] mb-1">Link (Boş = Otomatik Kategori)</label>
                            <input type="text" name="strip[{{ $idx }}][url]" value="{{ old("strip.{$idx}.url", $card['url'] ?? '') }}" placeholder="/kategori/..." class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] font-mono text-xs text-[#18201a]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-[#59645b] mb-1">Renk Teması</label>
                            <select name="strip[{{ $idx }}][theme]" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a]">
                                @foreach($themes as $tKey => $tData)
                                    <option value="{{ $tKey }}" @selected(($card['theme'] ?? 'emerald') === $tKey)>{{ $tData['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="pt-2 border-t border-[#eef1ed] space-y-2">
                            @if(!empty($card['image']))
                                <img src="{{ asset('storage/' . $card['image']) }}" alt="Şerit {{ $idx + 1 }}" class="w-full h-24 rounded-lg object-cover border border-[#e5e9e4]">
                            @endif
                            <input type="file" name="strip_image_{{ $idx }}" accept="image/*" class="block w-full text-[11px] text-[#59645b] file:mr-2 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-[11px] file:font-semibold file:bg-brand-50 file:text-brand-700 cursor-pointer">
                            @if(!empty($card['image']))
                                <label class="inline-flex items-center gap-1.5 text-[11px] text-rose-brand-600 font-semibold cursor-pointer">
                                    <input type="checkbox" name="remove_strip_image_{{ $idx }}" value="1" class="rounded text-rose-600">
                                    <span>Görseli kaldır</span>
                                </label>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ===================== SEKME 3: VİTRİN BÖLÜMLERİ ===================== --}}
        <div x-show="activeTab === 'sections'" x-cloak class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-6">
            <div>
                <h3 class="text-sm font-bold text-[#18201a]">Ana Sayfa Bölümleri &amp; Kategori Karuselleri</h3>
                <p class="text-xs text-[#59645b]">Ana sayfada hangi bölümlerin ve kategorilerin vitrine çıkacağını belirleyin.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1">Öne Çıkanlar Başlığı</label>
                    <input type="text" name="sections[featured_title]" value="{{ old('sections.featured_title', $sections['featured_title']) }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-sm font-semibold text-[#18201a]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1">Öne Çıkanlar Alt Başlığı</label>
                    <input type="text" name="sections[featured_subtitle]" value="{{ old('sections.featured_subtitle', $sections['featured_subtitle']) }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1">Öne Çıkan Ürün Adedi</label>
                    <select name="sections[featured_limit]" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a]">
                        @foreach([4, 8, 10, 12, 16, 20] as $lim)
                            <option value="{{ $lim }}" @selected((int) $sections['featured_limit'] === $lim)>{{ $lim }} Ürün Göster</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 pt-3 border-t border-[#e5e9e4]">
                @foreach([
                    ['key' => 'show_circle_categories', 'label' => 'Yuvarlak Kategori İkon Şeridi', 'desc' => 'Bento altında kaydırılabilir yuvarlak kategori halkaları'],
                    ['key' => 'show_campaign_carousel', 'label' => 'Kampanyalı Ürünler Şeridi', 'desc' => 'İndirimli çiçekleri yatay karusel olarak gösterir'],
                    ['key' => 'show_category_carousels', 'label' => 'Kategori Bazlı Vitrin Karuselleri', 'desc' => 'Seçili kategorilerin ürünlerini ayrı yatay vitrin yapar'],
                    ['key' => 'show_delivery_process', 'label' => '3 Adımlı Aynı Gün Teslimat Rehberi', 'desc' => 'Atölye hazırlık → Fotoğraf → Kurye süreç kutuları'],
                    ['key' => 'show_seo_band', 'label' => 'Aksaray Çiçekçilik SEO & Güven Kutusu', 'desc' => 'Kurumsal tanıtım ve istatistik rozetleri bandı'],
                    ['key' => 'show_faqs', 'label' => 'Sıkça Sorulan Sorular (SSS) Akordiyonu', 'desc' => 'Sayfa altındaki açılır soru-cevap bölümü'],
                ] as $toggle)
                    <label class="flex items-start gap-2.5 p-3 rounded-lg border border-[#e5e9e4] hover:bg-[#fafbfa] cursor-pointer">
                        <input
                            type="checkbox"
                            name="sections[{{ $toggle['key'] }}]"
                            value="1"
                            @checked(!empty($sections[$toggle['key']]))
                            class="mt-0.5 rounded border-[#c2cbbe] text-brand-600 focus:ring-brand-500"
                        >
                        <div>
                            <span class="block text-xs font-bold text-[#18201a]">{{ $toggle['label'] }}</span>
                            <span class="block text-[11px] text-[#59645b] mt-0.5">{{ $toggle['desc'] }}</span>
                        </div>
                    </label>
                @endforeach
            </div>

            <div class="pt-3 border-t border-[#e5e9e4]">
                <label class="block text-xs font-bold uppercase tracking-wider text-[#18201a] mb-2">
                    Ana Sayfada Yatay Vitrin Olarak Gösterilecek Kategoriler
                    <span class="font-normal normal-case text-[#59645b]">(Hiçbiri seçilmezse en dolu ilk 3 kategori otomatik gösterilir)</span>
                </label>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2.5">
                    @foreach($categories as $cat)
                        <label class="flex items-center gap-2 p-2.5 rounded-lg border border-[#e5e9e4] hover:bg-[#fafbfa] text-xs cursor-pointer">
                            <input
                                type="checkbox"
                                name="sections[carousel_category_ids][]"
                                value="{{ $cat->id }}"
                                @checked(in_array($cat->id, $sections['carousel_category_ids'] ?? [], true))
                                class="rounded border-[#c2cbbe] text-brand-600"
                            >
                            <span class="font-semibold text-[#18201a] truncate">{{ $cat->name }}</span>
                            <span class="text-[11px] text-[#59645b] ml-auto">({{ $cat->products_count }})</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ===================== SEKME 4: SSS & SEO BÖLÜMÜ ===================== --}}
        <div x-show="activeTab === 'faqs'" x-cloak class="space-y-6">
            <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4">
                <h3 class="text-sm font-bold text-[#18201a] border-b border-[#e5e9e4] pb-2">Ana Sayfa SEO &amp; Kurumsal Tanıtım Kutusu</h3>
                <div>
                    <label class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1">Tanıtım Başlığı</label>
                    <input type="text" name="sections[seo_band_title]" value="{{ old('sections.seo_band_title', $sections['seo_band_title']) }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-sm font-semibold text-[#18201a]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1">Tanıtım Paragrafı</label>
                    <textarea name="sections[seo_band_text]" rows="3" class="w-full p-3 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a]">{{ old('sections.seo_band_text', $sections['seo_band_text']) }}</textarea>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4">
                <div class="border-b border-[#e5e9e4] pb-3 flex items-center justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-bold text-[#18201a]">Sıkça Sorulan Sorular (SSS)</h3>
                        <p class="text-xs text-[#59645b]">Ana sayfanın altındaki açılır soru-cevap akordiyonu</p>
                    </div>
                    <button type="button" @click="addFaq()" class="h-8 px-3 rounded-lg bg-[#18201a] hover:bg-brand-700 text-white text-xs font-bold cursor-pointer transition">
                        + Yeni Soru Ekle
                    </button>
                </div>

                <div class="space-y-3">
                    <template x-for="(faq, idx) in faqs" :key="idx">
                        <div class="p-4 rounded-xl border border-[#e5e9e4] bg-[#fafbfa] space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-brand-700" x-text="'Soru #' + (idx + 1)"></span>
                                <button type="button" @click="removeFaq(idx)" class="text-xs font-semibold text-rose-brand-600 hover:underline cursor-pointer">
                                    Kaldır
                                </button>
                            </div>
                            <input
                                type="text"
                                :name="'faqs[' + idx + '][q]'"
                                x-model="faq.q"
                                placeholder="Soru başlığını yazın..."
                                class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] bg-white text-sm font-semibold text-[#18201a]"
                            >
                            <textarea
                                :name="'faqs[' + idx + '][a]'"
                                x-model="faq.a"
                                rows="2"
                                placeholder="Sorunun net cevabını yazın..."
                                class="w-full p-3 rounded-lg border border-[#e5e9e4] bg-white text-xs sm:text-sm text-[#18201a]"
                            ></textarea>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="h-10 px-6 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold inline-flex items-center gap-2 transition cursor-pointer">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                <span>Ana Sayfayı Kaydet</span>
            </button>
        </div>
    </form>
@endsection
