@extends('layouts.admin')

@section('title', 'Modül & Özellik Yönetimi (Feature Flags) — Deste Çiçekçilik')
@section('page_title', 'Modül & Özellik Yönetimi (Feature Flags)')

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-[#e5e9e4] p-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-sm font-bold text-[#18201a]">Sistem Modülleri &amp; Canlı Özellikler</h2>
                    <p class="text-xs text-[#59645b] mt-1 leading-relaxed">
                        Deste Çiçekçilik mimarisinde tüm özel kabiliyetler <strong>Feature Flag</strong> ile kontrol edilir. Kod değiştirmeden tek tıkla modülleri açıp kapatabilir, yoğun günlerde (örneğin 14 Şubat Sevgililer Günü, Anneler Günü) sistemi anında sadeleştirebilirsiniz.
                    </p>
                </div>
                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-brand-50 text-brand-700 border border-brand-100 shrink-0">
                    {{ $flags->where('is_enabled', true)->count() }} / {{ $flags->count() }} Modül Aktif
                </span>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-[#e5e9e4] overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#f7f9f6] text-xs font-semibold text-[#59645b] border-b border-[#e5e9e4]">
                    <tr>
                        <th class="py-3.5 px-4 w-12 text-center">#</th>
                        <th class="py-3.5 px-4">Modül Adı</th>
                        <th class="py-3.5 px-4">Açıklama</th>
                        <th class="py-3.5 px-4 font-mono text-xs text-[#59645b]">Teknik Anahtar (Key)</th>
                        <th class="py-3.5 px-4 text-center">Durum</th>
                        <th class="py-3.5 px-4 text-right">İşlem</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eef1ed]">
                    @foreach($flags as $flag)
                        <tr class="hover:bg-[#fafbfa]">
                            <td class="py-3.5 px-4 text-center font-mono text-xs text-[#59645b]">{{ $loop->iteration }}</td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-[#18201a]">{{ $flag->name }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-[#59645b] max-w-md">
                                {{ $flag->description }}
                            </td>
                            <td class="py-3.5 px-4 font-mono text-xs text-[#59645b]">
                                <code>{{ $flag->key }}</code>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($flag->is_enabled)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-brand-50 text-brand-700 border border-brand-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-brand-600"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-500 border border-gray-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                        Devre Dışı
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <form method="POST" action="{{ route('admin.feature-flags.toggle', $flag) }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer {{ $flag->is_enabled ? 'border border-[#e5e9e4] text-[#59645b] hover:bg-rose-brand-50 hover:text-rose-brand-600 hover:border-rose-brand-200' : 'bg-brand-600 text-white hover:bg-brand-700' }}"
                                    >
                                        {{ $flag->is_enabled ? 'Kapat' : 'Etkinleştir' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
