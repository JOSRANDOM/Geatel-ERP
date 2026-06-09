<?php

namespace Modules\Core\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Core\Models\TenantUser;
use Symfony\Component\HttpFoundation\Response;

class HasPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $userId = session('tenant_user_id');

        if (! $userId) {
            // Modo setup: si el tenant aún no tiene usuarios, permite el acceso
            // para poder crear roles y el primer usuario administrador.
            if (DB::connection('tenant')->table('users')->count() === 0) {
                return $next($request);
            }

            abort(403, 'Sin sesión de usuario en este tenant.');
        }

        $user = TenantUser::with('role.permissions')->find($userId);

        if (! $user || ! $user->hasPermission($permission)) {
            abort(403, "No tienes el permiso «{$permission}».");
        }

        return $next($request);
    }
}
