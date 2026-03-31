<?php

declare(strict_types=1);

namespace Tech\MainKernel\Providers\Platform;

use Illuminate\Foundation\AliasLoader;
use Orchid\Platform\Providers\FoundationServiceProvider;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Dashboard;
use Tech\MainKernel\Enums\AppScopeEnum;

final class FoundationPlatformServiceProvider extends FoundationServiceProvider
{
    public function register(): void
    {
        parent::register();

        $loader = AliasLoader::getInstance();
        $loader->alias('Dashboard', Dashboard::class);
        $loader->alias('Alert', Alert::class);
    }

    public function provides(): array
    {
        if (AppScopeEnum::PRIVATE->is(config('app.scope')) || AppScopeEnum::FULL->is(config('app.scope'))) {
            return parent::provides();
        }

        return [];
    }
}
