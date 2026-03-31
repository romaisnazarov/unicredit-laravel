<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Services\ControllerStrategy;

use Composer\InstalledVersions;
use Composer\Semver\VersionParser;
use Exception;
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
use Laravel\Socialite\Facades\Socialite;
use Orchid\Access\Impersonation;
use Orchid\Platform\Http\Controllers\Controller;
use Tech\Auth\Platform\AuthProviders\KeycloakAuthProvider;
use Tech\Auth\Platform\Events\AccessDeniedEvent;
use Tech\Auth\Platform\Exceptions\UserHasNotAnyRole;

class KeycloakControllerStrategy implements AuthControllerStrategy, AuthControllerRunStrategy
{
    protected StatefulGuard|SessionGuard|Guard $guard;

    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected Auth $auth,
        protected Logger $logger,
    ) {
        $this->guard = $this->auth->guard(config('platform.guard'));
    }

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
                'callback'
            ],
        ]);
    }

    /**
     * Handle a login request to the application.
     */
    public function login(Request $request, CookieJar $cookieJar): JsonResponse|RedirectResponse
    {
        return redirect()->route(config('platform.index'));
    }

    public function showLoginForm(Request $request): Factory|View|RedirectResponse
    {
        if ($this->guard->user() !== null) {
            return redirect()->route(config('platform.index'));
        }

        return view('auth-platform::auth.login-keycloak');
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
        $user = $request->cookie($this->nameForLock());

        /** @var KeycloakAuthProvider $provider */
        $provider = $this->guard->getProvider();

        $model = $provider->createModel()->find($user);

        $this->guard->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        $this->logger->info("User keycloak logged out: ", [
            'id' => $model->getKey(),
            'keycloak_id' => $model->getAttribute('keycloak_id'),
        ]);

        return redirect(
            config('keycloak.base_url').'/realms/'.
            config('keycloak.realm').'/protocol/openid-connect/logout?redirect_uri='.
            urlencode(route('platform.login'))
        );
    }

    /**
     * Get a unique identifier for the auth session value.
     */
    private function nameForLock(): string
    {
        return sprintf('%s_%s', $this->guard->getName(), '_orchid_lock');
    }

    public function callback(Request $request): ?RedirectResponse
    {
        try {
            $keycloakUser = Socialite::driver('keycloak')->user();

            /** @var KeycloakAuthProvider $provider */
            $provider = app(KeycloakAuthProvider::class);

            $user = $provider->retrieveByKeycloakToken([
                'access_token' => $keycloakUser->token,
                'id_token' => $keycloakUser->idToken,
            ]);

            if (!$user) {
                $this->logger->info('Callback from keycloak, user not found', $request->toArray());

                return redirect()->route('platform.login')->withErrors('Failed to authenticate with Keycloak');
            }

            $this->logger->info('Callback from keycloak, user login', [
                'id' => $user->getKey(),
                'keycloak_id' => $user->getAttribute('keycloak_id'),
            ]);

            $this->guard->login($user, true);

            return redirect()->intended(route(config('platform.index')));
        } catch (UserHasNotAnyRole $e) {
            event(new AccessDeniedEvent($e->getMessage(), 'no role'));
            $this->logger->error($e->getMessage());
            throw ValidationException::withMessages([
                'login_cn' => 'Пользователь не имеет роли, обратитесь к администратору!',
            ]);
        } catch (Exception $e) {
            $this->logger->error('Keycloak auth error: '.$e->getMessage());
        }

        return redirect()->route('platform.login')->withErrors('Keycloak authentication failed');
    }
}
