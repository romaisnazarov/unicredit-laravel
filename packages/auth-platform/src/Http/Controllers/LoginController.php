<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Http\Controllers;

use Illuminate\Contracts\View\Factory;
use Illuminate\Cookie\CookieJar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;
use Orchid\Platform\Http\Controllers\Controller;
use Tech\Auth\Platform\AuthProviders\MultiAuthProvider;
use Tech\Auth\Platform\Services\ControllerStrategy\AuthControllerStrategy;

class LoginController extends Controller implements AuthControllerStrategy
{
    protected AuthControllerStrategy $controllerStrategy;

    public function __construct(
        protected MultiAuthProvider $multiAuthProvider,
    ) {
        $this->controllerStrategy = $this->multiAuthProvider->resolveAuthController();
        $this->controllerStrategy->run($this);
    }

    public function login(Request $request, CookieJar $cookieJar): JsonResponse|RedirectResponse
    {
        return $this->controllerStrategy->login($request, $cookieJar);
    }

    public function showLoginForm(Request $request): Factory|View|RedirectResponse
    {
        return $this->controllerStrategy->showLoginForm($request);
    }

    public function resetCookieLockMe(CookieJar $cookieJar): RedirectResponse
    {
        return $this->controllerStrategy->resetCookieLockMe($cookieJar);
    }

    public function switchLogout(): RedirectResponse
    {
        return $this->controllerStrategy->switchLogout();
    }

    public function logout(Request $request): JsonResponse|RedirectResponse
    {
        return $this->controllerStrategy->logout($request);
    }

    public function callback(Request $request): ?RedirectResponse
    {
        return $this->controllerStrategy->callback($request);
    }

    public function keycloak(): \Symfony\Component\HttpFoundation\RedirectResponse|RedirectResponse
    {
        return Socialite::driver('keycloak')->redirect();
    }
}
