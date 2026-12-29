<?php

namespace App\Http\Middleware;

use App\Enums\AccountStatus;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user =$request->user();

        if (! $user) {
            return response()->json([
                'message' => 'غير مصرح بالدخول.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        if ($user->account_status !== AccountStatus::ACTIVE) {
            return response()->json([
                'message' => 'الحساب غير نشط أو موقوف.',
            ], Response::HTTP_FORBIDDEN);
        }

        $userRole = $user->role?->value ?? (string) $user->role;

        if (! in_array($userRole,$roles, true)) {
            return response()->json([
                'message' => 'ليس لديك صلاحية للوصول إلى هذا المورد.',
            ], Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}