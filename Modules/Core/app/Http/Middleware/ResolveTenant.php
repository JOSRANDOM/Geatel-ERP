<?php

namespace Modules\Core\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Central\Models\Tenant;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenantId = session('tenant_id');

        if (! $tenantId) {
            return redirect()->route('tenants.index')
                ->with('error', 'Selecciona una empresa primero.');
        }

        $tenant = Tenant::find($tenantId);

        if (! $tenant) {
            session()->forget(['tenant_id', 'tenant_name', 'tenant_db', 'tenant_user_id']);

            return redirect()->route('tenants.index')
                ->with('error', 'La empresa no existe.');
        }

        config(['database.connections.tenant.database' => $tenant->db_name]);
        DB::purge('tenant');
        DB::reconnect('tenant');

        app()->instance('current_tenant', $tenant);

        return $next($request);
    }
}
