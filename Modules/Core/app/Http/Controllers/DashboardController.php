<?php

namespace Modules\Core\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Modules\Core\Models\Role;
use Modules\Core\Models\TenantUser;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = session('tenant_user_id');

        if (! $userId) {
            $admin = TenantUser::with('role')->first();
            if ($admin) {
                session(['tenant_user_id' => $admin->id]);
                $userId = $admin->id;
            }
        }

        $user = $userId ? TenantUser::with('role.permissions')->find($userId) : null;

        return Inertia::render('Core/Dashboard/Index', [
            'user'          => $user,
            'usersCount'    => TenantUser::count(),
            'rolesCount'    => Role::count(),
            'productsCount' => DB::connection('tenant')->table('products')->count(),
        ]);
    }
}
