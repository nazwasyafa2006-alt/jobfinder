<?php

namespace Modules\Lamaran\Providers;

use Nwidart\Modules\Support\ModuleServiceProvider;

class LamaranServiceProvider extends ModuleServiceProvider
{
    protected string $name = 'Lamaran';

    protected string $nameLower = 'lamaran';

    protected array $providers = [
        EventServiceProvider::class,
        RouteServiceProvider::class,
    ];
}