<?php

declare(strict_types=1);

namespace Tech\MainKernel\Providers;

use Illuminate\Contracts\Foundation\CachesRoutes;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider;
use Tech\MainKernel\Enums\AppScopeEnum;

class RoutePublicMainKernelServiceProvider extends RouteServiceProvider
{
    public function map(): void
    {
        /**
         * TODO: Attention
         * Если попадаем в контейнер public, только тогда подключаем роутинг публичной части!!!
         * */
        if (AppScopeEnum::PUBLIC->is(config('app.scope')) || AppScopeEnum::FULL->is(config('app.scope'))) {
            if ($this->app instanceof CachesRoutes && $this->app->routesAreCached()) {
                return;
            }

            $this->registerRoutes();
        }
    }

    protected function registerRoutes(): void
    {
    }
}
