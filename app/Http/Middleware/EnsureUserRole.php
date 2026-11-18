<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_active) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors(['identifier' => 'Hesabınız şu anda pasif durumdadır.']);
        }

        $allowedRoles = array_filter(array_map(
            fn (string $role) => UserRole::tryFrom($role),
            $roles
        ));

        if (! empty($allowedRoles) && ! $user->hasRole(...$allowedRoles)) {
            abort(403, 'Bu alana erişim yetkiniz bulunmamaktadır.');
        }

        return $next($request);
    }
}
