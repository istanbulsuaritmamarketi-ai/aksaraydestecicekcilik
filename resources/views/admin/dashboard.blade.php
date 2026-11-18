@extends('layouts.admin')

@section('title', 'Genel Bakış — Deste Çiçekçilik Yönetim')
@section('page_title', 'Yönetim Paneli — Faz 1 Çekirdek Durumu')

@section('content')
    <div class="space-y-6">
        {{-- Özet Kartları --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-[#e5e9e4] p-4">
                <p class="text-xs font-medium text-[#59645b]">Marka / Hizmet Şehri</p>
                <p class="text-lg font-bold text-[#18201a] mt-1">{{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }}</p>
                <p class="text-xs text-brand-600 font-medium mt-1">{{ $siteSettings['city'] ?? 'Aksaray' }} (Tek Şehir)</p>
            </div>
            <div class="bg-white rounded-xl border border-[#e5e9e4] p-4">
                <p class="text-xs font-medium text-[#59645b]">Aktif Modül (Feature Flag)</p>
                <p class="text-lg font-bold text-[#18201a] mt-1">{{ $flags->where('is_enabled', true)->count() }} / {{ $flags->count() }}</p>
                <p class="text-xs text-[#59645b] mt-1">Hediye &amp; Şans Çarkı hariç</p>
            </div>
            <div class="bg-white rounded-xl border border-[#e5e9e4] p-4">
                <p class="text-xs font-medium text-[#59645b]">Kayıtlı Kullanıcı</p>
                <p class="text-lg font-bold text-[#18201a] mt-1">{{ $userCount }}</p>
                <p class="text-xs text-[#59645b] mt-1">Admin, Usta, Müşteri rolleri</p>
            </div>
            <div class="bg-white rounded-xl border border-[#e5e9e4] p-4">
                <p class="text-xs font-medium text-[#59645b]">Sipariş Durum Makinesi</p>
                <p class="text-lg font-bold text-[#18201a] mt-1">{{ count($orderStatuses) }} Durum</p>
                <p class="text-xs text-brand-600 font-medium mt-1">PHP Enum Korumalı</p>
            </div>
        </div>

        {{-- Modül Durumu & Sipariş Akışı --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl border border-[#e5e9e4] overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[#e5e9e4] flex items-center justify-between">
                    <h2 class="text-sm font-bold text-[#18201a]">Kayıtlı Modüller (Feature Flags)</h2>
                    <span class="text-xs text-[#59645b]">Faz 2'de aç/kapa ekranı bağlanacak</span>
                </div>
                <div class="divide-y divide-[#eef1ed]">
                    @foreach($flags as $flag)
                        <div class="px-5 py-3 flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm font-semibold text-[#18201a]">{{ $flag->name }}</p>
                                <p class="text-xs text-[#59645b]">{{ $flag->description }}</p>
                            </div>
                            <span class="shrink-0 text-xs font-semibold px-2.5 py-1 rounded-md {{ $flag->is_enabled ? 'bg-brand-50 text-brand-600' : 'bg-gray-100 text-gray-500' }}">
                                {{ $flag->is_enabled ? 'Aktif' : 'Pasif' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-xl border border-[#e5e9e4] overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[#e5e9e4]">
                    <h2 class="text-sm font-bold text-[#18201a]">Standart Sipariş Durum Akışı (OrderStatus Enum)</h2>
                </div>
                <div class="p-5 flex flex-wrap gap-2">
                    @foreach($orderStatuses as $status)
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-lg border {{ $status->badgeClasses() }}">
                            <span>{{ $status->label() }}</span>
                            <span class="opacity-60 font-mono">({{ $status->value }})</span>
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
