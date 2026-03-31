<?php

declare(strict_types=1);

namespace Tech\Icons\Providers;

use Cat4year\SvgReuser\Sanitizer\Sanitizer;
use Cat4year\SvgReuser\SvgStorage;
use Illuminate\Foundation\Console\AboutCommand;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Tech\Icons\Console\Commands\SpriteFromFileLoaderCommand;
use Tech\Icons\Console\Commands\SvgUseAdaptFromFrontendToComponentCommand;
use Tech\Icons\Repositories\IconInterface;
use Tech\Icons\Repositories\IconRepository;
use Tech\Icons\Services\EnshrinedSanitizerAdapter;
use Tech\Icons\View\Components\SvgSprite;
use Tech\Icons\View\Components\SvgUse;

final class IconsServiceProvider extends ServiceProvider
{
    /** @var array<class-string, class-string> */
    public array $bindings = [
        IconInterface::class => IconRepository::class,
        Sanitizer::class => EnshrinedSanitizerAdapter::class
    ];

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'svg-reuser');
        Blade::component('svg-sprite', SvgSprite::class);
        Blade::component('svg-use', SvgUse::class);

        AboutCommand::add(
            'Icons (Svg Reuser)',
            static fn () => [
                'version' => '0.0.1',
                'resource_sprite_path' => config('svg-reuser.resource_sprite_path'),
                'built_sprite_path' => config('svg-reuser.built_sprite_path'),
                'private_symbols_directory' => config('svg-reuser.private_symbols_directory'),
                'remove_prefix_after_save' => config('svg-reuser.remove_prefix_after_save'),
                'default_class_svg_sprite' => config('svg-reuser.default_class_svg_sprite'),
            ]
        );

        if ($this->app->runningInConsole()) {
            $this->commands([
                SpriteFromFileLoaderCommand::class,
                SvgUseAdaptFromFrontendToComponentCommand::class,
            ]);
        }
    }

    public function register(): void
    {
        foreach ($this->provides() as $provider) {
            $this->app->register($provider);
        }

        $this->app->singleton('svgStorage', SvgStorage::class);
    }

    /**
     * @return class-string[]
     */
    public function provides(): array
    {
        return [
            PlatformProvider::class
        ];
    }
}
