@extends('layouts.admin')

@section('title', 'Müşteriler — Deste Çiçekçilik Yönetim')
@section('page_title', 'Müşteri & Üye Yönetimi')

@section('content')
    <div class="space-y-5">
        {{-- Üst Özet Kartları --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl border border-[#e5e9e4] p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#59645b]">Sipariş Veren Tekil Müşteri</p>
                <p class="text-2xl font-extrabold text-[#18201a] mt-1">{{ $totalUniqueOrderCustomers }}</p>
                <p class="text-[11px] text-[#59645b] mt-0.5">Üye ve misafir siparişlerin tamamı</p>
            </div>
            <div class="bg-white rounded-xl border border-[#e5e9e4] p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#59645b]">Kayıtlı Web Üyeleri</p>
                <p class="text-2xl font-extrabold text-brand-700 mt-1">{{ $totalRegistered }}</p>
                <p class="text-[11px] text-[#59645b] mt-0.5">Siteye hesap oluşturarak üye olanlar</p>
            </div>
            <div class="bg-white rounded-xl border border-[#e5e9e4] p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#59645b]">Toplam Sipariş Hacmi</p>
                <p class="text-2xl font-extrabold text-[#18201a] mt-1">{{ number_format($totalOrdersRevenue, 2, ',', '.') }} ₺</p>
                <p class="text-[11px] text-[#59645b] mt-0.5">İptal edilmeyen siparişler toplamı</p>
            </div>
        </div>

        {{-- Arama & Sekme Çubuğu --}}
        <div class="bg-white rounded-xl border border-[#e5e9e4] p-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <a
                    href="{{ route('admin.customers.index', array_filter(['tab' => 'all', 'q' => $search ?: null])) }}"
                    class="px-3.5 py-2 rounded-lg text-xs font-bold transition {{ $tab === 'all' ? 'bg-brand-600 text-white' : 'bg-[#f7f9f6] text-[#18201a] hover:bg-[#eef1ed]' }}"
                >
                    Sipariş Müşterileri ({{ $orderCustomers->total() }})
                </a>
                <a
                    href="{{ route('admin.customers.index', array_filter(['tab' => 'registered', 'q' => $search ?: null])) }}"
                    class="px-3.5 py-2 rounded-lg text-xs font-bold transition {{ $tab === 'registered' ? 'bg-brand-600 text-white' : 'bg-[#f7f9f6] text-[#18201a] hover:bg-[#eef1ed]' }}"
                >
                    Kayıtlı Üyeler ({{ $registeredUsers->total() }})
                </a>
            </div>

            <form method="GET" action="{{ route('admin.customers.index') }}" class="flex items-center gap-2 w-full md:w-80">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Ad, telefon veya e-posta ara..."
                    class="flex-1 h-9 px-3 rounded-lg border border-[#e5e9e4] text-xs text-[#18201a] focus:border-brand-600 focus:outline-none"
                >
                <button type="submit" class="h-9 px-3.5 rounded-lg bg-[#18201a] hover:bg-brand-700 text-white text-xs font-semibold cursor-pointer">
                    Ara
                </button>
                @if($search !== '')
                    <a href="{{ route('admin.customers.index', ['tab' => $tab]) }}" class="h-9 px-2.5 rounded-lg border border-[#e5e9e4] text-xs flex items-center text-[#59645b]">
                        ✕
                    </a>
                @endif
            </form>
        </div>

        {{-- Sekme 1: Sipariş Müşterileri --}}
        @if($tab === 'all')
            <div class="bg-white rounded-xl border border-[#e5e9e4] overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#f7f9f6] text-xs font-semibold text-[#59645b] border-b border-[#e5e9e4]">
                            <tr>
                                <th class="py-3 px-4">Müşteri Adı</th>
                                <th class="py-3 px-4">Telefon &amp; E-posta</th>
                                <th class="py-3 px-4 text-center">Üyelik</th>
                                <th class="py-3 px-4 text-center">Sipariş Adedi</th>
                                <th class="py-3 px-4 text-right">Toplam Harcama</th>
                                <th class="py-3 px-4">Son Sipariş</th>
                                <th class="py-3 px-4 text-right">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#eef1ed]">
                            @forelse($orderCustomers as $cust)
                                @php $waPhone = \App\Services\WhatsAppService::sanitizePhone($cust->customer_phone); @endphp
                                <tr class="hover:bg-[#fafbfa]">
                                    <td class="py-3 px-4 font-semibold text-[#18201a]">
                                        {{ $cust->customer_name }}
                                    </td>
                                    <td class="py-3 px-4 text-xs">
                                        <p class="font-mono text-[#18201a]">{{ $cust->customer_phone }}</p>
                                        @if(!empty($cust->customer_email))
                                            <p class="text-[11px] text-[#59645b]">{{ $cust->customer_email }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        @if($cust->user_id)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-brand-50 text-brand-700 border border-brand-200">Kayıtlı Üye</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-gray-100 text-gray-600 border border-gray-200">Misafir</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-center font-mono text-xs font-bold text-[#18201a]">
                                        {{ $cust->order_count }}
                                    </td>
                                    <td class="py-3 px-4 text-right font-bold text-brand-700 whitespace-nowrap">
                                        {{ number_format((float) $cust->total_spent, 2, ',', '.') }} ₺
                                    </td>
                                    <td class="py-3 px-4 text-xs text-[#59645b] whitespace-nowrap">
                                        {{ $cust->last_order_at ? \Illuminate\Support\Carbon::parse($cust->last_order_at)->format('d.m.Y H:i') : '—' }}
                                    </td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a
                                                href="{{ route('admin.orders.index', ['q' => $cust->customer_phone]) }}"
                                                class="h-8 px-2.5 rounded-lg bg-brand-50 hover:bg-brand-100 text-brand-700 text-xs font-semibold inline-flex items-center transition"
                                            >
                                                Siparişleri
                                            </a>
                                            <a
                                                href="https://wa.me/{{ \App\Support\Telefon::wa($waPhone) }}"
                                                target="_blank"
                                                rel="noopener"
                                                class="h-8 px-2.5 rounded-lg bg-[#25D366]/15 hover:bg-[#25D366]/25 text-[#128C7E] text-xs font-semibold inline-flex items-center transition"
                                            >
                                                WhatsApp
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-10 text-center text-sm text-[#59645b]">
                                        Henüz sipariş veren müşteri bulunmuyor.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($orderCustomers->hasPages())
                    <div class="p-4 border-t border-[#e5e9e4]">
                        {{ $orderCustomers->links() }}
                    </div>
                @endif
            </div>
        @else
            {{-- Sekme 2: Kayıtlı Üyeler --}}
            <div class="bg-white rounded-xl border border-[#e5e9e4] overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#f7f9f6] text-xs font-semibold text-[#59645b] border-b border-[#e5e9e4]">
                            <tr>
                                <th class="py-3 px-4">Üye Adı</th>
                                <th class="py-3 px-4">E-posta &amp; Telefon</th>
                                <th class="py-3 px-4 text-center">Sipariş</th>
                                <th class="py-3 px-4 text-right">Harcama</th>
                                <th class="py-3 px-4">Kayıt Tarihi</th>
                                <th class="py-3 px-4 text-center">Durum</th>
                                <th class="py-3 px-4 text-right">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#eef1ed]">
                            @forelse($registeredUsers as $user)
                                <tr class="hover:bg-[#fafbfa]">
                                    <td class="py-3 px-4 font-semibold text-[#18201a]">{{ $user->name }}</td>
                                    <td class="py-3 px-4 text-xs">
                                        <p class="text-[#18201a]">{{ $user->email }}</p>
                                        @if($user->phone)
                                            <p class="font-mono text-[11px] text-[#59645b]">{{ $user->phone }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-center font-mono text-xs font-bold">{{ $user->orders_count }}</td>
                                    <td class="py-3 px-4 text-right font-bold text-brand-700 whitespace-nowrap">
                                        {{ number_format((float) ($user->orders_sum_total_amount ?? 0), 2, ',', '.') }} ₺
                                    </td>
                                    <td class="py-3 px-4 text-xs text-[#59645b] whitespace-nowrap">
                                        {{ $user->created_at?->format('d.m.Y') ?? '—' }}
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <form method="POST" action="{{ route('admin.customers.toggle', $user) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-2.5 py-1 rounded-md text-xs font-semibold cursor-pointer transition {{ $user->is_active ? 'bg-brand-50 text-brand-700 hover:bg-brand-100' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                                                {{ $user->is_active ? 'Aktif' : 'Pasif' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            @if($user->orders_count > 0)
                                                <a
                                                    href="{{ route('admin.orders.index', ['q' => $user->phone ?: $user->name]) }}"
                                                    class="h-8 px-2.5 rounded-lg bg-brand-50 hover:bg-brand-100 text-brand-700 text-xs font-semibold inline-flex items-center"
                                                >
                                                    Siparişleri
                                                </a>
                                            @endif
                                            <form method="POST" action="{{ route('admin.customers.destroy', $user) }}" onsubmit="return confirm('{{ $user->name }} adlı üye hesabını silmek istediğinizden emin misiniz?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="h-8 w-8 rounded-lg hover:bg-rose-brand-50 text-rose-brand-600 inline-flex items-center justify-center cursor-pointer" title="Üyeyi Sil">
                                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-10 text-center text-sm text-[#59645b]">
                                        Henüz kayıtlı üye bulunmuyor.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($registeredUsers->hasPages())
                    <div class="p-4 border-t border-[#e5e9e4]">
                        {{ $registeredUsers->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>
@endsection
