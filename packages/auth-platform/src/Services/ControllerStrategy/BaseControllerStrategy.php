<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Services\ControllerStrategy;

use Composer\InstalledVersions;
use Composer\Semver\VersionParser;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Auth\SessionGuard;
use Illuminate\Contracts\Auth\Factory as Auth;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Contracts\View\Factory;
use Illuminate\Cookie\CookieJar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Log\Logger;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Orchid\Access\Impersonation;
use Orchid\Platform\Http\Controllers\Controller;
use Tech\Auth\Platform\Events\AuthFailedEvent;
use Tech\Auth\Platform\Ldap\User;

class BaseControllerStrategy implements AuthControllerStrategy, AuthControllerRunStrategy
{
    /**
     * @var Guard|SessionGuard
     */
    protected StatefulGuard|SessionGuard|Guard $guard;


    public function run(Controller $controller): void
    {
        /**
         * @deprecated logic for older Laravel versions
         */
        $middleware = 'guest';

        if (InstalledVersions::satisfies(new VersionParser(), 'laravel/framework', '>11.17.0')) {
            $middleware = RedirectIfAuthenticated::class;
            RedirectIfAuthenticated::redirectUsing(static fn () => route(config('platform.index')));
        }

        $controller->middleware($middleware, [
            'except' => [
                'logout',
                'switchLogout',
            ],
        ]);
    }
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected Auth $auth,
        protected Logger $logger,
    ) {
        $this->guard = $this->auth->guard(config('platform.guard'));
    }

    /**
     * Handle a login request to the application.
     *
     *
     * @throws ValidationException
     */
    public function login(Request $request, CookieJar $cookieJar): JsonResponse|RedirectResponse
    {
        $request->validate([
            'email'    => 'required|string',
            'password' => 'required|string',
        ]);

        /**
         * @var $ldapUser User
         * */

        $auth = $this->guard->attempt(
            $request->only(['email', 'password']),
            $request->boolean('remember')
        );

        if (! $auth) {
            event(new AuthFailedEvent($request->get('email')));
            throw ValidationException::withMessages([
                'email' => __('The details you entered did not match our records. Please double-check and try again.'),
            ]);
        }

        if ($request->boolean('remember')) {
            $user = $cookieJar->forever($this->nameForLock(), $this->guard->id());
            $cookieJar->queue($user);
        }

        $this->logger->info('User logged in', $this->guard->user()->toArray());

        return $this->sendLoginResponse($request);
    }

    /**
     * Send the response after the user was authenticated.
     */
    protected function sendLoginResponse(Request $request): JsonResponse|RedirectResponse
    {
        $request->session()->regenerate();

        return $request->wantsJson()
            ? new JsonResponse([], 204)
            : redirect()->intended(route(config('platform.index')));
    }

    public function showLoginForm(Request $request): Factory|View
    {
        $user = $request->cookie($this->nameForLock());

        /** @var EloquentUserProvider $provider */
        $provider = $this->guard->getProvider();

        $model = $provider->createModel()->find($user);

        return view('platform::auth.login', [
            'isLockUser' => optional($model)->exists ?? false,
            'lockUser'   => $model,
        ]);
    }

    public function resetCookieLockMe(CookieJar $cookieJar): RedirectResponse
    {
        $lockUser = $cookieJar->forget($this->nameForLock());

        return redirect()->route('platform.login')->withCookie($lockUser);
    }

    public function switchLogout(): RedirectResponse
    {
        Impersonation::logout();

        return redirect()->route(config('platform.index'));
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request): JsonResponse|RedirectResponse
    {
        $this->logger->info('User logout', $this->guard->user()->toArray());

        $this->guard->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return $request->wantsJson()
            ? new JsonResponse([], 204)
            : redirect('/');
    }

    /**
     * Get a unique identifier for the auth session value.
     */
    protected function nameForLock(): string
    {
        return sprintf('%s_%s', $this->guard->getName(), '_orchid_lock');
    }

    public function callback(Request $request): ?RedirectResponse
    {
        return null;
    }
}
