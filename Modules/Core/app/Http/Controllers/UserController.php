<?php

namespace Modules\Core\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Modules\Core\Http\Requests\StoreUserRequest;
use Modules\Core\Http\Requests\UpdateUserRequest;
use Modules\Core\Models\Role;
use Modules\Core\Models\TenantUser;

class UserController extends Controller
{
    public function index()
    {
        return Inertia::render('Core/Users/Index', [
            'users' => TenantUser::with('role')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Core/Users/Create', [
            'roles' => Role::all(),
        ]);
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        TenantUser::create($data);

        return redirect()->route('tenant.users.index')
            ->with('success', 'Usuario creado.');
    }

    public function edit(TenantUser $user)
    {
        return Inertia::render('Core/Users/Edit', [
            'user'  => $user->load('role'),
            'roles' => Role::all(),
        ]);
    }

    public function update(UpdateUserRequest $request, TenantUser $user)
    {
        $data = $request->validated();

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        return redirect()->route('tenant.users.index')
            ->with('success', 'Usuario actualizado.');
    }

    public function destroy(TenantUser $user)
    {
        $user->delete();

        return redirect()->route('tenant.users.index')
            ->with('success', 'Usuario eliminado.');
    }

    public function switchUser(TenantUser $user)
    {
        session(['tenant_user_id' => $user->id]);

        return redirect()->route('tenant.dashboard')
            ->with('success', "Cambiado a usuario «{$user->name}».");
    }
}
