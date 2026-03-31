<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Services\ControllerStrategy;

use Illuminate\Contracts\View\Factory;
use Illuminate\Cookie\CookieJar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Tech\Auth\Platform\AuthProviders\LdapAuthProvider;
use Tech\Auth\Platform\Events\AccessDeniedEvent;
use Tech\Auth\Platform\Events\AuthFailedEvent;
use Tech\Auth\Platform\Exceptions\UserHasNotAnyRole;

class LdapControllerStrategy extends BaseControllerStrategy
{
    public function showLoginForm(Request $request): Factory|View
    {
        $user = $request->cookie($this->nameForLock());

        /** @var LdapAuthProvider $provider */
        $provider = $this->guard->getProvider();

        $model = $provider->createModel()->find($user);

        return view('auth-platform::auth.login-ldap', [
            'lockUser'   => $model,
        ]);
    }

    public function login(Request $request, CookieJar $cookieJar): JsonResponse|RedirectResponse
    {
        $request->validate([
            'login_cn'    => 'required|string',
            'password' => 'required|string',
        ]);

        try {
            $auth = $this->guard->attempt(
                $request->only(['login_cn', 'password']),
                $request->boolean('remember')
            );

            if (! $auth) {
                event(new AuthFailedEvent($request->get('login_cn')));
                throw ValidationException::withMessages([
                    'login_cn' => 'Проверьте введенные данные',
                ]);
            }
        } catch (UserHasNotAnyRole $e) {
            event(new AccessDeniedEvent($request->get('login_cn'), 'no role'));
            $this->logger->error($e->getMessage());
            throw ValidationException::withMessages([
                'login_cn' => 'Пользователь не имеет роли, обратитесь к администратору!',
            ]);
        }

        if ($request->boolean('remember')) {
            $user = $cookieJar->forever($this->nameForLock(), $this->guard->id());
            $cookieJar->queue($user);
        }

        return $this->sendLoginResponse($request);
    }
}
