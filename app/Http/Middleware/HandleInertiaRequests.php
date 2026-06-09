<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error'   => fn () => $request->session()->get('error'),
            ],
            'currentTenant' => fn () => $request->session()->get('tenant_name'),
            'tenants'       => fn () => $request->session()->has('tenant_id')
                ? \Modules\Central\Models\Tenant::orderBy('name')->get(['id', 'name'])
                : [],
        ]);
    }
}
