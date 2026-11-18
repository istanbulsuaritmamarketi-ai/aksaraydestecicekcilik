<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $rawPhone = preg_replace('/\D+/', '', (string) $request->input('phone')) ?? '';
        if (strlen($rawPhone) === 10 && str_starts_with($rawPhone, '5')) {
            $rawPhone = '0'.$rawPhone;
        } elseif (strlen($rawPhone) === 12 && str_starts_with($rawPhone, '90')) {
            $rawPhone = '0'.substr($rawPhone, 2);
        }

        $request->merge(['phone' => $rawPhone]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'phone' => ['required', 'string', 'regex:/^05\d{9}$/', 'unique:users,phone'],
            'email' => ['nullable', 'email', 'max:160', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ], [
            'name.required' => 'Lütfen adınızı ve soyadınızı yazın.',
            'phone.required' => 'Lütfen cep telefonu numaranızı yazın.',
            'phone.regex' => 'Cep telefonu numarası 05XX XXX XX XX formatında olmalıdır.',
            'phone.unique' => 'Bu telefon numarası ile kayıtlı bir hesap zaten var.',
            'email.email' => 'Geçerli bir e-posta adresi girin.',
            'email.unique' => 'Bu e-posta adresi ile kayıtlı bir hesap zaten var.',
            'password.required' => 'Lütfen bir şifre belirleyin.',
            'password.confirmed' => 'Şifre tekrarı uyuşmuyor.',
            'password.min' => 'Şifre en az 6 karakter olmalıdır.',
        ]);

        $email = ! empty($validated['email'])
            ? mb_strtolower($validated['email'])
            : $validated['phone'].'@musteri.destecicekcilik.com';

        $user = User::query()->create([
            'name' => trim($validated['name']),
            'phone' => $validated['phone'],
            'email' => $email,
            'password' => $validated['password'],
            'role' => UserRole::Customer,
            'is_active' => true,
        ]);

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()
            ->route('customer.account')
            ->with('status', 'Hesabınız oluşturuldu. Hoş geldiniz.');
    }
}
