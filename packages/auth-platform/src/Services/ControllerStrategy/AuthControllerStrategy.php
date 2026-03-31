<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Services\ControllerStrategy;

use Illuminate\Contracts\View\Factory;
use Illuminate\Cookie\CookieJar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

interface AuthControllerStrategy
{
    public function login(Request $request, CookieJar $cookieJar): JsonResponse|RedirectResponse;
    public function showLoginForm(Request $request): Factory|View|RedirectResponse;
    public function resetCookieLockMe(CookieJar $cookieJar): RedirectResponse;
    public function switchLogout(): RedirectResponse;
    public function logout(Request $request): JsonResponse|RedirectResponse;
    public function callback(Request $request): ?RedirectResponse;
}
