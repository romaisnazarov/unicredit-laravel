<?php

declare(strict_types=1);

namespace Tech\MainKernel\Providers\Platform;

use Orchid\Platform\Dashboard;
use Orchid\Platform\OrchidServiceProvider;
use Tech\MainKernel\Enums\AppScopeEnum;

class BasePlatformProvider extends OrchidServiceProvider
{
    public function boot(Dashboard $dashboard): void
    {
        /**
         * TODO: Attention
         * Если попадаем в контейнер private, только тогда подключаем роутинг админки!!!
         * */

        if (AppScopeEnum::PRIVATE->is(config('app.scope')) || AppScopeEnum::FULL->is(config('app.scope'))) {
            parent::boot($dashboard);
        }
    }
}
