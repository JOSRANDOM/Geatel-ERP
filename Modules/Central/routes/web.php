<?php

use Illuminate\Support\Facades\Route;
use Modules\Central\Http\Controllers\TenantController;

Route::get('/', [TenantController::class, 'index'])->name('tenants.index');

Route::resource('tenants', TenantController::class)
    ->except(['show'])
    ->names('tenants');

Route::post('tenants/{tenant}/enter', [TenantController::class, 'enter'])->name('tenants.enter');
Route::post('tenant/exit', [TenantController::class, 'exit'])->name('tenant.exit');
