<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'identifier' => ['required', 'string', 'max:160'],
            'password' => ['required', 'string'],
        ], [
            'identifier.required' => 'Lütfen e-posta adresinizi veya cep telefonunuzu girin.',
            'password.required' => 'Lütfen şifrenizi girin.',
        ]);

        $raw = trim($validated['identifier']);
        $normalizedPhone = preg_replace('/\D+/', '', $raw) ?? '';
        if (strlen($normalizedPhone) === 10 && str_starts_with($normalizedPhone, '5')) {
            $normalizedPhone = '0'.$normalizedPhone;
        } elseif (strlen($normalizedPhone) === 12 && str_starts_with($normalizedPhone, '90')) {
            $normalizedPhone = '0'.substr($normalizedPhone, 2);
        }

        $user = filter_var($raw, FILTER_VALIDATE_EMAIL)
            ? User::query()->where('email', mb_strtolower($raw))->first()
            : User::query()->where('phone', $normalizedPhone)->orWhere('email', mb_strtolower($raw))->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()
                ->withInput($request->only('identifier', 'remember'))
                ->withErrors(['identifier' => 'Giriş bilgileri hatalı. Lütfen kontrol edip tekrar deneyin.']);
        }

        if (! $user->is_active) {
            return back()
                ->withInput($request->only('identifier'))
                ->withErrors(['identifier' => 'Hesabınız şu anda pasif durumdadır.']);
        }

        Auth::login($user, $request->boolean('remember', true));
        $request->session()->regenerate();
        $request->session()->forget('url.intended');

        return redirect()->route($user->homeRoute());
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
