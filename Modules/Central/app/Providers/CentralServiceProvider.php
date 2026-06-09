<?php

namespace Modules\Central\Providers;

use Nwidart\Modules\Support\ModuleServiceProvider;

class CentralServiceProvider extends ModuleServiceProvider
{
    protected string $name = 'Central';
    protected string $nameLower = 'central';

    protected array $providers = [
        EventServiceProvider::class,
        RouteServiceProvider::class,
    ];
}
