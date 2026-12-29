@extends('layouts.storefront')

@section('title', 'Üye Ol — ' . ($siteSettings['site_name'] ?? 'Deste Çiçekçilik'))

@section('content')
    <section class="max-w-md mx-auto px-4 py-12 sm:py-16">
        <div class="rounded-2xl border border-line bg-white p-6 sm:p-8 shadow-xs">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-ink">Hızlı Üyelik</h1>
@satisacik
                <p class="text-sm text-muted mt-1">Siparişlerinizi ve kuponlarınızı kolayca takip etmek için birkaç saniyede üye olun.</p>
@else
                <p class="text-sm text-muted mt-1">Hesabınızı oluşturmak için birkaç saniyede üye olun.</p>
@endsatisacik
            </div>

            @if($errors->any())
                <div class="mb-4 rounded-lg border border-rose-brand-100 bg-rose-brand-50 px-3.5 py-2.5 text-sm text-rose-brand-600">
                    {{ $errors->first() }}
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('register.store') }}"
                x-data="{ submitting: false }"
                @submit="if (submitting) { $event.preventDefault(); return; } submitting = true;"
                class="space-y-4"
            >
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold text-ink mb-1.5">Ad Soyad</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        placeholder="Adınız ve soyadınız"
                        class="w-full h-11 px-3.5 rounded-lg border border-line bg-white text-sm text-ink focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>

                <div>
                    <label for="phone" class="block text-sm font-semibold text-ink mb-1.5">Cep Telefonu</label>
                    <input
                        id="phone"
                        name="phone"
                        type="tel"
                        value="{{ old('phone') }}"
                        required
                        placeholder="05XX XXX XX XX"
                        class="w-full h-11 px-3.5 rounded-lg border border-line bg-white text-sm text-ink focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-ink mb-1.5">E-posta <span class="text-xs font-normal text-muted">(İsteğe bağlı)</span></label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        placeholder="ornek@mail.com"
                        class="w-full h-11 px-3.5 rounded-lg border border-line bg-white text-sm text-ink focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="password" class="block text-sm font-semibold text-ink mb-1.5">Şifre</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            class="w-full h-11 px-3.5 rounded-lg border border-line bg-white text-sm text-ink focus:border-brand-600 focus:ring-brand-600"
                        >
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-ink mb-1.5">Şifre Tekrar</label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            class="w-full h-11 px-3.5 rounded-lg border border-line bg-white text-sm text-ink focus:border-brand-600 focus:ring-brand-600"
                        >
                    </div>
                </div>

                <button
                    type="submit"
                    :disabled="submitting"
                    class="w-full h-11 rounded-lg bg-brand-600 hover:bg-brand-700 disabled:opacity-60 text-white text-sm font-semibold transition cursor-pointer"
                >
                    <span x-show="!submitting">Hesap Oluştur</span>
                    <span x-show="submitting" x-cloak>Oluşturuluyor...</span>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-line text-center text-sm text-muted">
                Zaten üye misiniz?
                <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:underline">Giriş yapın</a>
            </div>
        </div>
    </section>
@endsection
