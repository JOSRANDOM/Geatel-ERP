<?php

namespace Modules\Central\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Modules\Central\Http\Requests\StoreTenantRequest;
use Modules\Central\Http\Requests\UpdateTenantRequest;
use Modules\Central\Models\Tenant;
use Symfony\Component\Console\Output\BufferedOutput;

class TenantController extends Controller
{
    public function index()
    {
        return Inertia::render('Central/Tenants/Index', [
            'tenants' => Tenant::latest()->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Central/Tenants/Create');
    }

    public function store(StoreTenantRequest $request)
    {
        $data   = $request->validated();
        $tenant = Tenant::create([
            'name'  => $data['name'],
            'email' => $data['email'] ?? null,
        ]);

        try {
            $adminId = $this->provisionTenant($tenant, $data);
        } catch (\Throwable $e) {
            DB::statement("DROP DATABASE IF EXISTS `{$tenant->db_name}`");
            $tenant->delete();

            return back()->with('error', "Error al aprovisionar la empresa: {$e->getMessage()}");
        }

        // Auto-login al tenant recién creado como el usuario administrador
        session([
            'tenant_id'      => $tenant->id,
            'tenant_name'    => $tenant->name,
            'tenant_db'      => $tenant->db_name,
            'tenant_user_id' => $adminId,
        ]);

        return redirect()->route('tenant.dashboard')
            ->with('success', "Empresa «{$tenant->name}» creada. Bienvenido, {$data['admin_name']}.");
    }

    public function edit(Tenant $tenant)
    {
        return Inertia::render('Central/Tenants/Edit', ['tenant' => $tenant]);
    }

    public function update(UpdateTenantRequest $request, Tenant $tenant)
    {
        $tenant->update($request->validated());

        return redirect()->route('tenants.index')
            ->with('success', 'Empresa actualizada.');
    }

    public function destroy(Tenant $tenant)
    {
        try {
            DB::statement("DROP DATABASE IF EXISTS `{$tenant->db_name}`");
            $tenant->delete();
        } catch (\Throwable $e) {
            return back()->with('error', "Error al eliminar la empresa: {$e->getMessage()}");
        }

        return redirect()->route('tenants.index')
            ->with('success', 'Empresa eliminada.');
    }

    public function enter(Tenant $tenant)
    {
        session([
            'tenant_id'   => $tenant->id,
            'tenant_name' => $tenant->name,
            'tenant_db'   => $tenant->db_name,
        ]);

        session()->forget('tenant_user_id');

        return redirect()->route('tenant.dashboard');
    }

    public function exit()
    {
        session()->forget(['tenant_id', 'tenant_name', 'tenant_db', 'tenant_user_id']);

        return redirect()->route('tenants.index');
    }

    private function provisionTenant(Tenant $tenant, array $adminData): int
    {
        DB::statement("CREATE DATABASE IF NOT EXISTS `{$tenant->db_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        $this->configureTenantConnection($tenant->db_name);

        foreach (['Core', 'Inventory'] as $module) {
            Artisan::call('migrate', [
                '--database' => 'tenant',
                '--path'     => "Modules/{$module}/database/migrations",
                '--force'    => true,
            ], new BufferedOutput());
        }

        $this->seedDefaultPermissions();

        return $this->createAdminUser($adminData);
    }

    private function createAdminUser(array $data): int
    {
        $now  = now();
        $conn = DB::connection('tenant');

        $roleId = $conn->table('roles')->insertGetId([
            'name'       => 'Administrador',
            'slug'       => 'admin',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $permIds = $conn->table('permissions')->pluck('id');
        $conn->table('role_permission')->insert(
            $permIds->map(fn ($id) => ['role_id' => $roleId, 'permission_id' => $id])->all()
        );

        return $conn->table('users')->insertGetId([
            'name'       => $data['admin_name'],
            'email'      => $data['admin_email'],
            'password'   => Hash::make($data['admin_password']),
            'role_id'    => $roleId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    private function seedDefaultPermissions(): void
    {
        $now = now();

        $permissions = [
            ['slug' => 'ver-productos',       'name' => 'Ver productos'],
            ['slug' => 'gestionar-productos',  'name' => 'Gestionar productos'],
            ['slug' => 'gestionar-roles',      'name' => 'Gestionar roles'],
            ['slug' => 'gestionar-usuarios',   'name' => 'Gestionar usuarios'],
        ];

        foreach ($permissions as $perm) {
            DB::connection('tenant')->table('permissions')->updateOrInsert(
                ['slug' => $perm['slug']],
                ['name' => $perm['name'], 'created_at' => $now, 'updated_at' => $now]
            );
        }
    }

    private function configureTenantConnection(string $dbName): void
    {
        config(['database.connections.tenant.database' => $dbName]);
        DB::purge('tenant');
        DB::reconnect('tenant');
    }
}
