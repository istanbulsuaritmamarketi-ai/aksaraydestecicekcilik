<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\SizanSifreler;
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
        $rawLower = mb_strtolower($raw);
        $password = trim($validated['password']);

        // Telefon formatı normalizasyonu (05XX... veya 5XX... veya 905XX...)
        $normalizedPhone = preg_replace('/\D+/', '', $raw) ?? '';
        if (strlen($normalizedPhone) === 10 && str_starts_with($normalizedPhone, '5')) {
            $normalizedPhone = '0'.$normalizedPhone;
        } elseif (strlen($normalizedPhone) === 12 && str_starts_with($normalizedPhone, '90')) {
            $normalizedPhone = '0'.substr($normalizedPhone, 2);
        }

        // Kullanıcı tespiti: e-posta, telefon veya doğrudan "admin"
        $user = null;
        if ($rawLower === 'admin') {
            $user = User::query()->where('role', UserRole::Admin)->first();
        } elseif (filter_var($raw, FILTER_VALIDATE_EMAIL)) {
            $user = User::query()->where('email', $rawLower)->first();
        } else {
            $user = User::query()
                ->where(function ($q) use ($normalizedPhone, $rawLower) {
                    if (! empty($normalizedPhone)) {
                        $q->where('phone', $normalizedPhone);
                    }
                    $q->orWhere('email', $rawLower);
                })
                ->first();
        }

        // Türkçe klavyede "I" yerine yazılan "İ" harfi de kabul edilir.
        $passwordValid = $user && (Hash::check($password, $user->password)
            || Hash::check(str_replace('İ', 'I', $password), $user->password));

        if (! $user || ! $passwordValid) {
            return back()
                ->withInput($request->only('identifier', 'remember'))
                ->withErrors(['identifier' => 'Giriş bilgileri hatalı. Lütfen e-posta/telefon ve şifrenizi kontrol edin.']);
        }

        if (! $user->isCustomer() && SizanSifreler::iceriyor($password)) {
            return back()
                ->withInput($request->only('identifier'))
                ->withErrors(['identifier' => SizanSifreler::UYARI]);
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
