<?php

declare(strict_types=1);

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tech\MainKernel\Enums\AppScopeEnum;
use Tech\MainKernel\Http\Middleware\RedirectFromAdminPortMiddleware;
use Tech\MainKernel\Http\Middleware\ThrottleRequests;
use Tech\MainKernel\Services\LocalizationService;
use Tech\Page\Builder\Http\Controllers\PageBuilderController;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        health: '/up',
    )
    ->withMiddleware(static function (Middleware $middleware): void {
        $middleware->prepend([
            RedirectFromAdminPortMiddleware::class
        ]);

        $middleware->alias([
            'throttle' => ThrottleRequests::class,
        ]);
    })
    ->withSchedule(static function (Schedule $schedule): void {
    })
    ->withExceptions(static function (Exceptions $exceptions): void {
        if (AppScopeEnum::PUBLIC->isNot(config('app.scope'))) {
            return;
        }

        $exceptions->renderable(static function (NotFoundHttpException $e, Request $request) {
            $requestWithCorrectLocale = app(LocalizationService::class)->handleRequest($request);
            $view = app(PageBuilderController::class)->error(
                $requestWithCorrectLocale,
                HttpResponse::HTTP_NOT_FOUND
            );

            return response($view->render(), HttpResponse::HTTP_NOT_FOUND);
        });

        if (config('app.debug') === true) {
            return;
        }

        $exceptions->respond(static function (HttpResponse $response) {
            if ($response->getStatusCode() === 500) {
                $requestWithCorrectLocale = app(LocalizationService::class)->handleRequest(request());
                $view = app(PageBuilderController::class)->error(
                    $requestWithCorrectLocale,
                    HttpResponse::HTTP_INTERNAL_SERVER_ERROR
                );

                try {
                    return response($view->render(), HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
                } catch (Throwable) {
                    return response(
                        view('errors::500'),
                        HttpResponse::HTTP_INTERNAL_SERVER_ERROR
                    );
                }
            }

            return $response;
        });
    })->create();
