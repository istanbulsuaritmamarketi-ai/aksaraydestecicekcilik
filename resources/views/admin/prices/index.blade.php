@extends('layouts.admin')

@section('title', 'Özel Gün Toplu Fiyat Motoru — Deste Çiçekçilik')
@section('page_title', 'Özel Gün Toplu Fiyatlandırma & Snapshot Rollback')

@section('content')
    <div class="space-y-6">

        @if (session('status'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('status') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">✕</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm font-medium">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- AKTİF ÖZEL GÜN FİYATLANDIRMASI BANNERI --}}
        @if($activeSnapshot)
            <div class="bg-gradient-to-r from-amber-500 to-amber-600 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="space-y-2">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-black/20 text-xs font-bold uppercase tracking-wider text-amber-100">
                            <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                            Şu Anda Yürürlükte
                        </div>
                        <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">
                            {{ $activeSnapshot->title }}
                        </h2>
                        <p class="text-xs sm:text-sm text-amber-100 leading-relaxed max-w-2xl">
                            Bu fiyat artışı <strong>{{ $activeSnapshot->applied_at->format('d.m.Y H:i') }}</strong> tarihinde
                            <strong>{{ count($activeSnapshot->snapshot_data ?? []) }}</strong> adet aktif ürüne uygulandı.
                            Kapsam: <strong>{{ $activeSnapshot->category?->name ?? 'Tüm Katalog Ürünleri' }}</strong>.
                        </p>
                    </div>

                    <div class="shrink-0">
                        <form action="{{ route('admin.prices.rollback', $activeSnapshot) }}" method="POST" onsubmit="return confirm('Özel gün fiyatları sonlandırılarak tüm ürünlerin fiyatları orijinal haline döndürülecektir. Onaylıyor musunuz?')">
                            @csrf
                            <button
                                type="submit"
                                class="h-12 px-6 rounded-xl bg-white text-stone-900 font-extrabold text-sm hover:bg-stone-100 shadow-md transition flex items-center gap-2 cursor-pointer"
                            >
                                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/></svg>
                                <span>Tek Tıkla Eski Fiyatlara Geri Dön (Rollback)</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        {{-- YENİ ÖZEL GÜN FİYAT ARTIŞI UYGULAMA FORMU --}}
        <div class="bg-white rounded-2xl border border-[#e5e9e4] shadow-sm p-6">
            <div class="flex items-center justify-between border-b border-[#e5e9e4] pb-4 mb-6">
                <div>
                    <h3 class="text-base font-bold text-[#18201a]">Özel Gün Toplu Zam Uygula</h3>
                    <p class="text-xs text-[#7d887f] mt-0.5">Sevgililer Günü, Anneler Günü veya mezat artışlarında tüm ürünlere veya seçili kategoriye anında fiyat uygulayın.</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-[#f0f3ef] text-[#59645b]">
                    Aktif Ürün Sayısı: <strong>{{ $totalProductCount }}</strong>
                </span>
            </div>

            {{-- Hızlı Şablon Butonları (Presets) --}}
            <div class="mb-6">
                <label class="block text-xs font-semibold text-[#59645b] mb-2">Özel Gün Hızlı Şablonları:</label>
                <div class="flex flex-wrap gap-2">
                    <button
                        type="button"
                        onclick="fillPreset('14 Şubat Sevgililer Günü %25 Zam', 'sevgililer_gunu', 'percentage', 25)"
                        class="px-3 py-1.5 rounded-lg border border-[#e5e9e4] bg-[#fafbfa] hover:bg-brand-50 hover:border-brand-300 text-xs font-medium text-[#18201a] transition cursor-pointer"
                    >
                        🌹 Sevgililer Günü (%25)
                    </button>
                    <button
                        type="button"
                        onclick="fillPreset('Anneler Günü %20 Özel Fiyatlandırma', 'anneler_gunu', 'percentage', 20)"
                        class="px-3 py-1.5 rounded-lg border border-[#e5e9e4] bg-[#fafbfa] hover:bg-brand-50 hover:border-brand-300 text-xs font-medium text-[#18201a] transition cursor-pointer"
                    >
                        💐 Anneler Günü (%20)
                    </button>
                    <button
                        type="button"
                        onclick="fillPreset('Öğretmenler Günü +150 TL Artış', 'ogretmenler_gunu', 'fixed', 150)"
                        class="px-3 py-1.5 rounded-lg border border-[#e5e9e4] bg-[#fafbfa] hover:bg-brand-50 hover:border-brand-300 text-xs font-medium text-[#18201a] transition cursor-pointer"
                    >
                        🌸 Öğretmenler Günü (+150 TL)
                    </button>
                    <button
                        type="button"
                        onclick="fillPreset('8 Mart Dünya Kadınlar Günü %20', 'kadinlar_gunu', 'percentage', 20)"
                        class="px-3 py-1.5 rounded-lg border border-[#e5e9e4] bg-[#fafbfa] hover:bg-brand-50 hover:border-brand-300 text-xs font-medium text-[#18201a] transition cursor-pointer"
                    >
                        🌷 Kadınlar Günü (%20)
                    </button>
                </div>
            </div>

            <form action="{{ route('admin.prices.store') }}" method="POST" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="title" class="block text-xs font-semibold text-[#18201a] mb-1.5">İşlem / Kampanya Başlığı *</label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            required
                            placeholder="Örn: 14 Şubat Sevgililer Günü %25 Fiyat Artışı"
                            class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                        >
                    </div>

                    <div>
                        <label for="special_occasion" class="block text-xs font-semibold text-[#18201a] mb-1.5">Özel Gün Türü</label>
                        <select
                            id="special_occasion"
                            name="special_occasion"
                            class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                        >
                            <option value="">Genel / Diğer Özel Gün</option>
                            <option value="sevgililer_gunu">14 Şubat Sevgililer Günü</option>
                            <option value="anneler_gunu">Anneler Günü</option>
                            <option value="ogretmenler_gunu">24 Kasım Öğretmenler Günü</option>
                            <option value="kadinlar_gunu">8 Mart Kadınlar Günü</option>
                            <option value="babalar_gunu">Babalar Günü</option>
                            <option value="yilbasi">Yılbaşı Dönemi</option>
                        </select>
                    </div>

                    <div>
                        <label for="action_type" class="block text-xs font-semibold text-[#18201a] mb-1.5">Fiyat Değişim Türü *</label>
                        <select
                            id="action_type"
                            name="action_type"
                            required
                            class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                        >
                            <option value="percentage">Yüzdelik Artış (% Zam)</option>
                            <option value="fixed">Sabit Tutar Ekleme (+TL Zam)</option>
                        </select>
                    </div>

                    <div>
                        <label for="action_value" class="block text-xs font-semibold text-[#18201a] mb-1.5">Uygulanacak Değer (% veya TL) *</label>
                        <input
                            type="number"
                            id="action_value"
                            name="action_value"
                            value="{{ old('action_value', '20') }}"
                            step="0.01"
                            min="0.01"
                            required
                            placeholder="Örn: 20 veya 150"
                            class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs font-bold text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                        >
                    </div>

                    <div class="md:col-span-2">
                        <label for="category_id" class="block text-xs font-semibold text-[#18201a] mb-1.5">Kapsam (Hangi Ürünlere Uygulansın?)</label>
                        <select
                            id="category_id"
                            name="category_id"
                            class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                        >
                            <option value="">Tüm Aktif Ürünler (Tüm Katalog)</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-[#7d887f] mt-1.5">
                            * Sistem işlem yapmadan önce etkilenen tüm ürünlerin eski fiyatlarını güvenli bir snapshot (fotoğraf) olarak saklar. Özel gün bittiğinde tek tıkla eski fiyatlara dönebilirsiniz.
                        </p>
                    </div>
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        class="h-11 px-6 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-sm transition flex items-center gap-2 cursor-pointer"
                    >
                        <span>Fiyat Artışını Uygula &amp; Snapshot Kaydet</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- GEÇMİŞ SNAPSHOT VE GERİ ALMA GEÇMİŞİ --}}
        <div class="bg-white rounded-2xl border border-[#e5e9e4] shadow-sm overflow-hidden">
            <div class="p-5 border-b border-[#e5e9e4] bg-[#fbfcfb] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-[#18201a]">Fiyat Değişikliği &amp; Rollback Geçmişi</h3>
                    <p class="text-xs text-[#7d887f]">Daha önce uygulanan ve geri alınan tüm özel gün işlemleri</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#f7f9f6] text-[#59645b] uppercase font-bold border-b border-[#e5e9e4]">
                        <tr>
                            <th class="py-3 px-4">Tarih</th>
                            <th class="py-3 px-4">İşlem Başlığı</th>
                            <th class="py-3 px-4">Kapsam</th>
                            <th class="py-3 px-4 text-center">Artış</th>
                            <th class="py-3 px-4 text-center">Durum</th>
                            <th class="py-3 px-4 text-right">İşlem</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f0f3ef]">
                        @forelse($snapshots as $snap)
                            <tr>
                                <td class="py-3.5 px-4 text-[#59645b]">
                                    {{ $snap->applied_at->format('d.m.Y H:i') }}
                                </td>
                                <td class="py-3.5 px-4 font-bold text-[#18201a]">
                                    {{ $snap->title }}
                                </td>
                                <td class="py-3.5 px-4 text-[#59645b]">
                                    {{ $snap->category?->name ?? 'Tüm Ürünler' }} ({{ count($snap->snapshot_data ?? []) }} ürün)
                                </td>
                                <td class="py-3.5 px-4 text-center font-bold text-[#18201a]">
                                    @if($snap->action_type === 'percentage')
                                        %{{ number_format((float) $snap->action_value, 0) }}
                                    @else
                                        +{{ number_format((float) $snap->action_value, 2, ',', '.') }} ₺
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    @if($snap->isActive())
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">
                                            ● Yürürlükte
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-stone-100 text-stone-600">
                                            Geri Alındı ({{ $snap->rolled_back_at?->format('d.m.Y H:i') }})
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    @if($snap->isActive())
                                        <form action="{{ route('admin.prices.rollback', $snap) }}" method="POST" class="inline" onsubmit="return confirm('Bu fiyatları eski haline döndürmek istediğinize emin misiniz?')">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 rounded bg-amber-600 hover:bg-amber-700 text-white font-bold text-[11px] transition">
                                                Geri Al (Rollback)
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-[#7d887f] text-[11px]">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-xs text-[#7d887f]">
                                    Henüz kaydedilmiş bir özel gün fiyatlandırması bulunmuyor.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($snapshots->hasPages())
                <div class="p-4 border-t border-[#e5e9e4]">
                    {{ $snapshots->links() }}
                </div>
            @endif
        </div>

    </div>

    <script>
        function fillPreset(title, occasion, type, val) {
            document.getElementById('title').value = title;
            document.getElementById('special_occasion').value = occasion;
            document.getElementById('action_type').value = type;
            document.getElementById('action_value').value = val;
        }
    </script>
@endsection
