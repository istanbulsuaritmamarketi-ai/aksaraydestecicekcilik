@extends('layouts.admin')

@section('title', 'Sözleşmeler & Yasal Metinler — Yönetim Paneli')
@section('page_title', 'Sözleşmeler & Yasal Sayfa Metinleri')

@section('header_actions')
    <button
        type="submit"
        form="legal-form"
        class="h-9 px-4 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer"
    >
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
        <span>Değişiklikleri Kaydet</span>
    </button>
@endsection

@section('content')
    @php
        $legalSeed = collect($documents)->mapWithKeys(fn ($doc) => [
            $doc['id'] => [
                'content' => old($doc['field'], $doc['value']),
                'defaultTemplate' => $doc['default_template'],
            ],
        ]);
    @endphp

    <script>
        window.__legalSeed = @json($legalSeed);

        window.legalManager = function () {
            const docs = {};
            const defaults = {};
            for (const [id, data] of Object.entries(window.__legalSeed || {})) {
                docs[id] = data.content || '';
                defaults[id] = data.defaultTemplate || '';
            }

            return {
                activeTab: 'kvkk',
                viewMode: 'split',
                showCompanyDrawer: false,
                docs,
                defaults,

                isCustom(id) {
                    return (this.docs[id] || '').trim().length > 0;
                },

                wordCount(id) {
                    const text = (this.isCustom(id) ? this.docs[id] : this.defaults[id]).trim();
                    return text ? text.split(/\s+/).length : 0;
                },

                loadDefaultTemplate(id) {
                    if (this.isCustom(id) && !confirm('Mevcut özel metnin üzerine sitedeki varsayılan ayrıntılı şablon yüklensin mi?')) {
                        return;
                    }
                    this.docs[id] = this.defaults[id] || '';
                },

                resetToDefault(id) {
                    if (!this.isCustom(id)) return;
                    if (!confirm('Özel metin silinsin ve sitede otomatik şirket şablonu yayınlansın mı?')) {
                        return;
                    }
                    this.docs[id] = '';
                },

                insertSnippet(id, before, after = '') {
                    const el = document.getElementById('editor_' + id);
                    if (!el) return;

                    const start = el.selectionStart || 0;
                    const end = el.selectionEnd || 0;
                    const current = this.docs[id] || '';
                    const selected = current.slice(start, end);
                    const replacement = before + (selected || (after ? 'metin' : '')) + after;

                    this.docs[id] = current.slice(0, start) + replacement + current.slice(end);

                    this.$nextTick(() => {
                        el.focus();
                        const cursorPos = start + replacement.length;
                        el.setSelectionRange(cursorPos, cursorPos);
                    });
                },

                renderPreview(id) {
                    const raw = this.isCustom(id) ? this.docs[id] : (this.defaults[id] || '');
                    const escaped = raw
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;');

                    const lines = escaped.split(/\r?\n/);
                    let html = '';
                    let inList = false;

                    const inlineFormat = (txt) => txt
                        .replace(/\*\*(.+?)\*\*/g, '<strong class="font-bold text-[#18201a]">$1</strong>')
                        .replace(/\*(.+?)\*/g, '<em class="italic">$1</em>');

                    for (const line of lines) {
                        const trimmed = line.trim();
                        if (!trimmed) {
                            if (inList) {
                                html += '</ul>';
                                inList = false;
                            }
                            continue;
                        }
                        if (trimmed.startsWith('- ')) {
                            if (!inList) {
                                html += '<ul class="list-disc pl-5 space-y-1 text-xs text-[#3b463d] my-2">';
                                inList = true;
                            }
                            html += '<li>' + inlineFormat(trimmed.slice(2)) + '</li>';
                            continue;
                        }
                        if (inList) {
                            html += '</ul>';
                            inList = false;
                        }
                        if (trimmed === '---') {
                            html += '<hr class="my-4 border-[#e5e9e4]">';
                        } else if (trimmed.startsWith('### ')) {
                            html += '<h4 class="text-sm font-bold text-brand-900 mt-4 mb-1.5">' + inlineFormat(trimmed.slice(4)) + '</h4>';
                        } else if (trimmed.startsWith('## ')) {
                            html += '<h3 class="text-sm sm:text-base font-extrabold text-[#18201a] mt-5 mb-2 border-b border-[#eef1ed] pb-1">' + inlineFormat(trimmed.slice(3)) + '</h3>';
                        } else if (trimmed.startsWith('# ')) {
                            html += '<h2 class="text-base sm:text-lg font-extrabold text-brand-900 mt-4 mb-2">' + inlineFormat(trimmed.slice(2)) + '</h2>';
                        } else {
                            html += '<p class="text-xs sm:text-[13px] text-[#3b463d] leading-relaxed my-2">' + inlineFormat(trimmed) + '</p>';
                        }
                    }
                    if (inList) html += '</ul>';
                    return html;
                }
            };
        };
    </script>

    <form id="legal-form" method="POST" action="{{ route('admin.legal.store') }}" x-data="legalManager()" class="space-y-6">
        @csrf

        {{-- Üst Durum & Hızlı Seçim Kartları (4 Sözleşme) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5">
            @foreach($documents as $doc)
                <div
                    @click="activeTab = '{{ $doc['id'] }}'"
                    :class="activeTab === '{{ $doc['id'] }}' ? 'border-brand-600 ring-2 ring-brand-600/15 bg-white shadow-xs' : 'border-[#e5e9e4] bg-white hover:border-brand-600/40'"
                    class="rounded-xl border p-4 cursor-pointer transition flex flex-col justify-between gap-3"
                >
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#f3f6f2] text-[#59645b]">{{ $doc['badge'] }}</span>
                            <template x-if="isCustom('{{ $doc['id'] }}')">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-brand-50 text-brand-700 border border-brand-200">Özel Metin</span>
                            </template>
                            <template x-if="!isCustom('{{ $doc['id'] }}')">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Hazır Şablon</span>
                            </template>
                        </div>
                        <h2 class="text-sm font-bold text-[#18201a]">{{ $doc['title'] }}</h2>
                        <p class="text-[11px] text-[#59645b] leading-snug">{{ $doc['usage'] }}</p>
                    </div>

                    <div class="flex items-center justify-between pt-2 border-t border-[#eef1ed] text-[11px]">
                        <span class="text-[#59645b]" x-text="wordCount('{{ $doc['id'] }}') + ' kelime'"></span>
                        <a
                            href="{{ $doc['route'] }}"
                            target="_blank"
                            @click.stop
                            class="font-semibold text-brand-700 hover:underline inline-flex items-center gap-1"
                        >
                            <span>Canlı Sayfa</span>
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14 21 3"/></svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Satıcı / Şirket Künye Bilgileri Özeti & Düzenleme Çekmecesi --}}
        <div class="bg-white rounded-xl border border-[#e5e9e4] overflow-hidden">
            <div class="px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 bg-[#fafbfa]">
                <div class="space-y-0.5">
                    <div class="flex items-center gap-2">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#18201a]">Sözleşmelerde Kullanılan Şirket &amp; Satıcı Bilgileri</h3>
                    </div>
                    <p class="text-xs text-[#59645b]">
                        <strong>{{ $settings['site_name'] ?? 'Deste Çiçekçilik' }}</strong>
                        • {{ $settings['phone'] ?? '' }}
                        • {{ $settings['email'] ?? '' }}
                        @if(!empty($settings['tax_number']))
                            • VKN: {{ $settings['tax_number'] }}
                        @endif
                        @if(!empty($settings['mersis_number']))
                            • MERSİS: {{ $settings['mersis_number'] }}
                        @endif
                    </p>
                </div>
                <button
                    type="button"
                    @click="showCompanyDrawer = !showCompanyDrawer"
                    class="h-8 px-3 rounded-lg border border-[#d5dcd3] bg-white hover:bg-[#f3f6f2] text-xs font-semibold text-[#18201a] transition cursor-pointer"
                    x-text="showCompanyDrawer ? 'Bilgileri Gizle' : 'Şirket Bilgilerini Düzenle'"
                ></button>
            </div>

            <div x-show="showCompanyDrawer" x-cloak class="p-5 border-t border-[#e5e9e4] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label for="site_name" class="block text-[11px] font-bold uppercase tracking-wider text-[#59645b] mb-1">Firma / Mağaza Ünvanı</label>
                    <input type="text" id="site_name" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? 'Deste Çiçekçilik') }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a]">
                </div>
                <div>
                    <label for="phone" class="block text-[11px] font-bold uppercase tracking-wider text-[#59645b] mb-1">Telefon / WhatsApp</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $settings['phone'] ?? '') }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a]">
                </div>
                <div>
                    <label for="email" class="block text-[11px] font-bold uppercase tracking-wider text-[#59645b] mb-1">Resmi E-posta (KVKK Başvuru)</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $settings['email'] ?? '') }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a]">
                </div>
                <div class="sm:col-span-2">
                    <label for="address" class="block text-[11px] font-bold uppercase tracking-wider text-[#59645b] mb-1">Açık Adres</label>
                    <input type="text" id="address" name="address" value="{{ old('address', $settings['address'] ?? '') }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a]">
                </div>
                <div>
                    <label for="working_hours" class="block text-[11px] font-bold uppercase tracking-wider text-[#59645b] mb-1">Teslimat / Çalışma Saatleri</label>
                    <input type="text" id="working_hours" name="working_hours" value="{{ old('working_hours', $settings['working_hours'] ?? '08:30 – 22:00') }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a]">
                </div>
                <div>
                    <label for="tax_office" class="block text-[11px] font-bold uppercase tracking-wider text-[#59645b] mb-1">Vergi Dairesi</label>
                    <input type="text" id="tax_office" name="tax_office" value="{{ old('tax_office', $settings['tax_office'] ?? '') }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a]">
                </div>
                <div>
                    <label for="tax_number" class="block text-[11px] font-bold uppercase tracking-wider text-[#59645b] mb-1">Vergi / T.C. Kimlik No</label>
                    <input type="text" id="tax_number" name="tax_number" value="{{ old('tax_number', $settings['tax_number'] ?? '') }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] font-mono text-xs text-[#18201a]">
                </div>
                <div>
                    <label for="mersis_number" class="block text-[11px] font-bold uppercase tracking-wider text-[#59645b] mb-1">MERSİS No</label>
                    <input type="text" id="mersis_number" name="mersis_number" value="{{ old('mersis_number', $settings['mersis_number'] ?? '') }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] font-mono text-xs text-[#18201a]">
                </div>
                <div>
                    <label for="trade_registry_number" class="block text-[11px] font-bold uppercase tracking-wider text-[#59645b] mb-1">Ticaret Sicil No</label>
                    <input type="text" id="trade_registry_number" name="trade_registry_number" value="{{ old('trade_registry_number', $settings['trade_registry_number'] ?? '') }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] font-mono text-xs text-[#18201a]">
                </div>
                <div>
                    <label for="city" class="block text-[11px] font-bold uppercase tracking-wider text-[#59645b] mb-1">Yetkili Şehir / Mahkeme İli</label>
                    <input type="text" id="city" name="city" value="{{ old('city', $settings['city'] ?? 'Aksaray') }}" class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a]">
                </div>
            </div>
        </div>

        {{-- Aktif Sözleşme Düzenleyicisi --}}
        @foreach($documents as $doc)
            <div x-show="activeTab === '{{ $doc['id'] }}'" x-cloak class="bg-white rounded-xl border border-[#e5e9e4] overflow-hidden">
                {{-- Belge Başlığı & Görünüm Modu --}}
                <div class="p-5 border-b border-[#e5e9e4] flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-base font-extrabold text-[#18201a]">{{ $doc['title'] }}</h3>
                            <template x-if="isCustom('{{ $doc['id'] }}')">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-brand-50 text-brand-700 border border-brand-200">Özel Metin Aktif</span>
                            </template>
                            <template x-if="!isCustom('{{ $doc['id'] }}')">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Varsayılan Şirket Şablonu Aktif</span>
                            </template>
                        </div>
                        <p class="text-xs text-[#59645b]">{{ $doc['description'] }}</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        {{-- Görünüm Modu --}}
                        <div class="inline-flex rounded-lg border border-[#e5e9e4] bg-[#f7f9f6] p-0.5 text-[11px] font-semibold">
                            <button type="button" @click="viewMode = 'edit'" :class="viewMode === 'edit' ? 'bg-white text-[#18201a] shadow-2xs' : 'text-[#59645b]'" class="px-2.5 py-1 rounded-md cursor-pointer transition">Sadece Editör</button>
                            <button type="button" @click="viewMode = 'split'" :class="viewMode === 'split' ? 'bg-white text-[#18201a] shadow-2xs' : 'text-[#59645b]'" class="px-2.5 py-1 rounded-md cursor-pointer transition hidden lg:inline-block">Bölünmüş Önizleme</button>
                            <button type="button" @click="viewMode = 'preview'" :class="viewMode === 'preview' ? 'bg-white text-[#18201a] shadow-2xs' : 'text-[#59645b]'" class="px-2.5 py-1 rounded-md cursor-pointer transition">Müşteri Görünümü</button>
                        </div>

                        <a
                            href="{{ $doc['route'] }}"
                            target="_blank"
                            class="h-8 px-3 rounded-lg border border-[#d5dcd3] hover:bg-[#f7f9f6] text-xs font-semibold text-[#18201a] inline-flex items-center gap-1 transition"
                        >
                            <span>Canlıda Gör</span>
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14 21 3"/></svg>
                        </a>
                    </div>
                </div>

                {{-- Biçimlendirme & Hazır Şablon Araç Çubuğu --}}
                <div class="px-5 py-2.5 bg-[#f7f9f6] border-b border-[#e5e9e4] flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="text-[11px] font-bold text-[#59645b] mr-1">Biçim:</span>
                        <button type="button" @click="insertSnippet('{{ $doc['id'] }}', '## ', '')" class="px-2 py-1 rounded border border-[#d5dcd3] bg-white hover:bg-[#eef1ed] text-[11px] font-bold text-[#18201a] cursor-pointer">Başlık</button>
                        <button type="button" @click="insertSnippet('{{ $doc['id'] }}', '### ', '')" class="px-2 py-1 rounded border border-[#d5dcd3] bg-white hover:bg-[#eef1ed] text-[11px] font-bold text-[#18201a] cursor-pointer">Alt Başlık</button>
                        <button type="button" @click="insertSnippet('{{ $doc['id'] }}', '**', '**')" class="px-2 py-1 rounded border border-[#d5dcd3] bg-white hover:bg-[#eef1ed] text-[11px] font-extrabold text-[#18201a] cursor-pointer">Kalın</button>
                        <button type="button" @click="insertSnippet('{{ $doc['id'] }}', '*', '*')" class="px-2 py-1 rounded border border-[#d5dcd3] bg-white hover:bg-[#eef1ed] text-[11px] italic font-semibold text-[#18201a] cursor-pointer">İtalik</button>
                        <button type="button" @click="insertSnippet('{{ $doc['id'] }}', '- ', '')" class="px-2 py-1 rounded border border-[#d5dcd3] bg-white hover:bg-[#eef1ed] text-[11px] font-semibold text-[#18201a] cursor-pointer">• Liste</button>

                        <span class="hidden sm:inline text-[#d5dcd3] mx-1">|</span>
                        <span class="text-[11px] font-bold text-[#59645b] mr-1">Hızlı Ekle:</span>
                        <button type="button" @click="insertSnippet('{{ $doc['id'] }}', @js($settings['site_name'] ?? 'Deste Çiçekçilik'))" class="px-2 py-1 rounded border border-brand-200 bg-brand-50 hover:bg-brand-100 text-[11px] font-semibold text-brand-700 cursor-pointer">Firma Adı</button>
                        <button type="button" @click="insertSnippet('{{ $doc['id'] }}', @js($settings['phone'] ?? ''))" class="px-2 py-1 rounded border border-brand-200 bg-brand-50 hover:bg-brand-100 text-[11px] font-semibold text-brand-700 cursor-pointer">Telefon</button>
                        <button type="button" @click="insertSnippet('{{ $doc['id'] }}', @js($settings['email'] ?? ''))" class="px-2 py-1 rounded border border-brand-200 bg-brand-50 hover:bg-brand-100 text-[11px] font-semibold text-brand-700 cursor-pointer">E-posta</button>
                        <button type="button" @click="insertSnippet('{{ $doc['id'] }}', @js($settings['address'] ?? ''))" class="px-2 py-1 rounded border border-brand-200 bg-brand-50 hover:bg-brand-100 text-[11px] font-semibold text-brand-700 cursor-pointer">Adres</button>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <button
                            type="button"
                            @click="loadDefaultTemplate('{{ $doc['id'] }}')"
                            class="h-7 px-2.5 rounded-md bg-[#18201a] hover:bg-brand-700 text-white text-[11px] font-semibold transition cursor-pointer"
                        >
                            Hazır Şablonu Düzenlemek İçin Doldur
                        </button>
                        <button
                            type="button"
                            x-show="isCustom('{{ $doc['id'] }}')"
                            @click="resetToDefault('{{ $doc['id'] }}')"
                            class="h-7 px-2.5 rounded-md border border-rose-brand-200 bg-rose-brand-50 hover:bg-rose-brand-100 text-rose-brand-700 text-[11px] font-semibold transition cursor-pointer"
                        >
                            Özel Metni Temizle (Varsayılana Dön)
                        </button>
                    </div>
                </div>

                {{-- Editör ve Canlı Önizleme Alanı --}}
                <div class="grid grid-cols-1" :class="viewMode === 'split' ? 'lg:grid-cols-2 lg:divide-x lg:divide-[#e5e9e4]' : ''">
                    {{-- Metin Editörü --}}
                    <div x-show="viewMode !== 'preview'" class="p-5 space-y-2">
                        <div class="flex items-center justify-between">
                            <label for="editor_{{ $doc['id'] }}" class="text-xs font-bold text-[#18201a]">
                                Metin Editörü
                            </label>
                            <span class="text-[11px] text-[#59645b]" x-text="isCustom('{{ $doc['id'] }}') ? 'Özel metin düzenleniyor' : 'Boş (Varsayılan şablon aktif)'"></span>
                        </div>
                        <textarea
                            id="editor_{{ $doc['id'] }}"
                            name="{{ $doc['field'] }}"
                            x-model="docs['{{ $doc['id'] }}']"
                            rows="18"
                            placeholder="Sitenizdeki hazır metni birebir düzenlemek isterseniz üstteki 'Hazır Şablonu Düzenlemek İçin Doldur' butonuna tıklayın; isterseniz sıfırdan kendi metninizi yazın. Boş bırakırsanız sitede sağdaki hazır metin yayınlanır."
                            class="w-full p-4 rounded-xl border border-[#d5dcd3] text-xs sm:text-[13px] font-mono leading-relaxed text-[#18201a] focus:border-brand-600 focus:outline-none bg-[#fcfdfc]"
                        ></textarea>
                    </div>

                    {{-- Canlı Müşteri Önizlemesi --}}
                    <div x-show="viewMode !== 'edit'" class="p-5 bg-[#fafbfa] space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-[#18201a]">Müşterinin Sitede Göreceği Önizleme</span>
                            <span
                                class="text-[11px] font-semibold"
                                :class="isCustom('{{ $doc['id'] }}') ? 'text-brand-700' : 'text-amber-700'"
                                x-text="isCustom('{{ $doc['id'] }}') ? 'Yayındaki Özel Metin' : 'Yayındaki Hazır Şablon'"
                            ></span>
                        </div>
                        <div
                            class="bg-white rounded-xl border border-[#e5e9e4] p-5 max-h-[440px] overflow-y-auto"
                            x-html="renderPreview('{{ $doc['id'] }}')"
                        ></div>
                    </div>
                </div>

                {{-- Alt Kaydet Çubuğu --}}
                <div class="px-5 py-3.5 bg-[#f7f9f6] border-t border-[#e5e9e4] flex flex-wrap items-center justify-between gap-3">
                    <span class="text-[11px] text-[#59645b]">
                        Tüm sekmelerde yaptığınız değişiklikler tek tıkla veritabanına kaydedilir ve önbellek otomatik temizlenir.
                    </span>
                    <button
                        type="submit"
                        class="h-10 px-5 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold inline-flex items-center gap-2 transition cursor-pointer"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        <span>Sözleşmeleri Kaydet</span>
                    </button>
                </div>
            </div>
        @endforeach
    </form>
@endsection
