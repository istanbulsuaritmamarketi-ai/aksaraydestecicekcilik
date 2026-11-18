@extends('layouts.storefront')

@section('title', 'Hesabım — ' . ($siteSettings['site_name'] ?? 'Deste Çiçekçilik'))

@section('content')
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-line">
            <div>
                <h1 class="text-2xl font-bold text-ink">Hoş geldiniz, {{ $user->name }}</h1>
                <p class="text-sm text-muted mt-1">{{ $user->phone ?: $user->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="h-10 px-4 rounded-lg border border-line hover:border-rose-brand-600/40 text-sm font-semibold text-rose-brand-600 transition cursor-pointer">
                    Güvenli Çıkış
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
            <div class="rounded-xl border border-line bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-muted">Aktif Siparişler</p>
                <p class="text-2xl font-bold text-ink mt-2">0</p>
                <p class="text-xs text-muted mt-1">Sipariş geçmişi Faz 4'te bağlanacak.</p>
            </div>
            <div class="rounded-xl border border-line bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-muted">Tanımlı Kuponlar</p>
                <p class="text-2xl font-bold text-ink mt-2">0</p>
                <p class="text-xs text-muted mt-1">Kupon cüzdanı Faz 4'te bağlanacak.</p>
            </div>
            <div class="rounded-xl border border-line bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-muted">Hesap Türü</p>
                <p class="text-2xl font-bold text-brand-600 mt-2">{{ $user->role->label() }}</p>
                <p class="text-xs text-muted mt-1">Aksaray — Deste Çiçekçilik</p>
            </div>
        </div>
    </section>
@endsection
