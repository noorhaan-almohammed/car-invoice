<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = Auth::user();

        if ($user && in_array($user->role, $roles) && (int) $user->inable === 1) {
            return $next($request);
        }
  // المستخدم مسجل لكن موقوف
    if ($user && (int) $user->inable === 0) {
        return response()->view('errors.account_disabled', [], 403);
    }
        abort(403, 'غير مصرح لك بالدخول إلى هذه الصفحة.');
    }
}
