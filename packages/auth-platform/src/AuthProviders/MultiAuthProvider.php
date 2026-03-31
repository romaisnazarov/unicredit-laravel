<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\AuthProviders;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Tech\Auth\Platform\Services\ControllerStrategy\AuthControllerStrategy;
use Tech\Auth\Platform\Services\ControllerStrategy\BaseControllerStrategy;
use Tech\Auth\Platform\Services\KeycloakService;
use Tech\Auth\Platform\Services\LdapService;
use Arr;
use SensitiveParameter;

class MultiAuthProvider implements UserProvider
{
    public function retrieveById($identifier)
    {
        return $this->getProvider()->retrieveById($identifier);
    }

    public function retrieveByToken($identifier, $token)
    {
        return $this->getProvider()->retrieveByToken($identifier, $token);
    }

    public function updateRememberToken(Authenticatable $user, $token): void
    {
        $this->getProvider()->updateRememberToken($user, $token);
    }

    public function retrieveByCredentials(#[SensitiveParameter] array $credentials)
    {
        return $this->getProvider()->retrieveByCredentials($credentials);
    }

    public function validateCredentials(Authenticatable $user, array $credentials)
    {
        return $this->getProvider()->validateCredentials($user, $credentials);
    }

    public function getProvider(): UserProvider
    {
        $method = config('auth.method', 'users');

        $init = match ($method) {
            'ldap' => static function () {
                $params = Arr::get(config('auth.providers'), 'ldap');
                $service = app(LdapService::class);
                return new LdapAuthProvider(
                    $service,
                    app($params['database']['model']),
                    $params['database'] ?? []
                );
            },
            'keycloak' => static function () {
                $params = Arr::get(config('auth.providers'), 'keycloak');
                $service = app(KeycloakService::class);
                return new KeycloakAuthProvider($service, app($params['model']));
            },
            default => static function () {
                $params = Arr::get(config('auth.providers'), 'users');
                return new EloquentUserProvider(app('hash'), $params['model']);
            },
        };

        return $init();
    }

    public function rehashPasswordIfRequired(Authenticatable $user, #[SensitiveParameter] array $credentials, bool $force = false): void
    {
        $this->getProvider()->rehashPasswordIfRequired($user, $credentials, $force);
    }

    public function createModel()
    {
        return $this->getProvider()->createModel();
    }

    public function resolveAuthController(): AuthControllerStrategy
    {
        return method_exists($this->getProvider(), 'resolveAuthController') ? $this->getProvider()->resolveAuthController() : resolve(BaseControllerStrategy::class);
    }
}
