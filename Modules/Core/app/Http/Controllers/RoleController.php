<?php

namespace Modules\Core\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Modules\Core\Http\Requests\StoreRoleRequest;
use Modules\Core\Http\Requests\UpdateRoleRequest;
use Modules\Core\Models\Permission;
use Modules\Core\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        return Inertia::render('Core/Roles/Index', [
            'roles' => Role::with('permissions')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Core/Roles/Create', [
            'permissions' => Permission::all(),
        ]);
    }

    public function store(StoreRoleRequest $request)
    {
        $data = $request->validated();

        $role = Role::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
        ]);

        if (! empty($data['permissions'])) {
            $role->permissions()->sync($data['permissions']);
        }

        return redirect()->route('tenant.roles.index')
            ->with('success', 'Rol creado.');
    }

    public function edit(Role $role)
    {
        return Inertia::render('Core/Roles/Edit', [
            'role'        => $role->load('permissions'),
            'permissions' => Permission::all(),
        ]);
    }

    public function update(UpdateRoleRequest $request, Role $role)
    {
        $data = $request->validated();

        $role->update([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
        ]);

        $role->permissions()->sync($data['permissions'] ?? []);

        return redirect()->route('tenant.roles.index')
            ->with('success', 'Rol actualizado.');
    }

    public function destroy(Role $role)
    {
        $role->delete();

        return redirect()->route('tenant.roles.index')
            ->with('success', 'Rol eliminado.');
    }
}
