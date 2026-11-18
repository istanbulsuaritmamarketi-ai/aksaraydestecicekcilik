@extends('layouts.storefront')

@section('title', 'Giriş Yap — ' . ($siteSettings['site_name'] ?? 'Deste Çiçekçilik'))

@section('content')
    <section class="max-w-md mx-auto px-4 py-12 sm:py-16">
        <div class="rounded-2xl border border-line bg-white p-6 sm:p-8 shadow-xs">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-ink">Giriş Yap</h1>
                <p class="text-sm text-muted mt-1">Cep telefonu numaranız veya e-posta adresinizle oturum açın.</p>
            </div>

            @if($errors->any())
                <div class="mb-4 rounded-lg border border-rose-brand-100 bg-rose-brand-50 px-3.5 py-2.5 text-sm text-rose-brand-600">
                    {{ $errors->first() }}
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('login.store') }}"
                x-data="{ submitting: false }"
                @submit="if (submitting) { $event.preventDefault(); return; } submitting = true;"
                class="space-y-4"
            >
                @csrf

                <div>
                    <label for="identifier" class="block text-sm font-semibold text-ink mb-1.5">Cep Telefonu veya E-posta</label>
                    <input
                        id="identifier"
                        name="identifier"
                        type="text"
                        value="{{ old('identifier') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="05XX XXX XX XX veya ornek@mail.com"
                        class="w-full h-11 px-3.5 rounded-lg border border-line bg-white text-sm text-ink focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-ink mb-1.5">Şifre</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="w-full h-11 px-3.5 rounded-lg border border-line bg-white text-sm text-ink focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-muted cursor-pointer">
                    <input type="checkbox" name="remember" value="1" checked class="rounded border-line text-brand-600 focus:ring-brand-600">
                    <span>Oturumumu açık tut</span>
                </label>

                <button
                    type="submit"
                    :disabled="submitting"
                    class="w-full h-11 rounded-lg bg-brand-600 hover:bg-brand-700 disabled:opacity-60 text-white text-sm font-semibold transition cursor-pointer"
                >
                    <span x-show="!submitting">Giriş Yap</span>
                    <span x-show="submitting" x-cloak>Giriş yapılıyor...</span>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-line text-center text-sm text-muted">
                Hesabınız yok mu?
                <a href="{{ route('register') }}" class="font-semibold text-brand-600 hover:underline">Hemen üye olun</a>
            </div>
        </div>
    </section>
@endsection
