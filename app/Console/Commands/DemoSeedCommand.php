<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Modules\Central\Models\Tenant;
use Modules\Core\Models\Permission;
use Modules\Core\Models\Role;
use Modules\Core\Models\TenantUser;
use Modules\Inventory\Models\Product;

class DemoSeedCommand extends Command
{
    protected $signature = 'demo:seed';
    protected $description = 'Crea 2 tenants demo con migraciones, roles, usuarios y productos de prueba';

    public function handle(): int
    {
        $this->info('Ejecutando demo:seed...');

        $tenants = [
            ['name' => 'Acme Corporation', 'email' => 'admin@acme.com'],
            ['name' => 'Beta Industries', 'email' => 'admin@beta.com'],
        ];

        foreach ($tenants as $data) {
            $this->seedTenant($data);
        }

        $this->newLine();
        $this->info('demo:seed completado. 2 tenants creados.');

        return self::SUCCESS;
    }

    private function seedTenant(array $data): void
    {
        $this->line("  Creando tenant: {$data['name']}");

        $tenant = Tenant::firstOrCreate(
            ['email' => $data['email']],
            $data
        );

        DB::statement("CREATE DATABASE IF NOT EXISTS `{$tenant->db_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $this->line("    ✓ BD «{$tenant->db_name}» creada");

        $this->switchToTenant($tenant->db_name);

        foreach (['Core', 'Inventory'] as $module) {
            Artisan::call('migrate', [
                '--database' => 'tenant',
                '--path'     => "Modules/{$module}/database/migrations",
                '--force'    => true,
            ]);
            $this->line("    ✓ Migraciones de módulo {$module} ejecutadas");
        }

        $viewPerm        = Permission::firstOrCreate(['slug' => 'ver-productos'],        ['name' => 'Ver productos']);
        $manageProdPerm  = Permission::firstOrCreate(['slug' => 'gestionar-productos'],  ['name' => 'Gestionar productos']);
        $manageRolesPerm = Permission::firstOrCreate(['slug' => 'gestionar-roles'],      ['name' => 'Gestionar roles']);
        $manageUsersPerm = Permission::firstOrCreate(['slug' => 'gestionar-usuarios'],   ['name' => 'Gestionar usuarios']);

        $adminRole = Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Administrador']);
        $adminRole->permissions()->sync([
            $viewPerm->id,
            $manageProdPerm->id,
            $manageRolesPerm->id,
            $manageUsersPerm->id,
        ]);

        $viewerRole = Role::firstOrCreate(['slug' => 'visor'], ['name' => 'Visor']);
        $viewerRole->permissions()->sync([$viewPerm->id]);

        $this->line('    ✓ Roles y permisos creados');

        TenantUser::firstOrCreate(
            ['email' => $data['email']],
            [
                'name'     => 'Admin ' . $tenant->name,
                'password' => bcrypt('password'),
                'role_id'  => $adminRole->id,
            ]
        );

        TenantUser::firstOrCreate(
            ['email' => 'visor@' . $tenant->slug . '.com'],
            [
                'name'     => 'Visor ' . $tenant->name,
                'password' => bcrypt('password'),
                'role_id'  => $viewerRole->id,
            ]
        );

        $this->line('    ✓ Usuarios creados (admin + visor)');

        $products = [
            ['name' => 'Laptop Pro X',    'sku' => 'LAP-001-' . $tenant->slug, 'price' => 1299.99, 'stock' => 15],
            ['name' => 'Mouse Inalámbrico','sku' => 'MOU-002-' . $tenant->slug, 'price' => 29.99,   'stock' => 100],
            ['name' => 'Monitor 27"',     'sku' => 'MON-003-' . $tenant->slug, 'price' => 349.00,  'stock' => 25],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['sku' => $product['sku']], $product);
        }

        $this->line('    ✓ 3 productos de prueba creados');
    }

    private function switchToTenant(string $dbName): void
    {
        config(['database.connections.tenant.database' => $dbName]);
        DB::purge('tenant');
        DB::reconnect('tenant');
    }
}
