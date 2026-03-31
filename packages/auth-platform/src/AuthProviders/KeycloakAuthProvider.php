<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\AuthProviders;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use SensitiveParameter;
use Tech\Auth\Platform\Models\User;
use Tech\Auth\Platform\Services\ControllerStrategy\AuthControllerRunStrategy;
use Tech\Auth\Platform\Services\ControllerStrategy\AuthControllerStrategy;
use Tech\Auth\Platform\Services\ControllerStrategy\KeycloakControllerStrategy;
use Tech\Auth\Platform\Services\KeycloakService;

class KeycloakAuthProvider implements UserProvider
{
    public function __construct(
        protected KeycloakService $keycloakService,
        protected User $user,
    ) {
    }

    public function retrieveById($identifier)
    {
        $model = $this->createModel();

        return $this->newModelQuery($model)
            ->where($model->getAuthIdentifierName(), $identifier)
            ->first();
    }

    public function retrieveByToken($identifier, #[SensitiveParameter] $token)
    {
        $model = $this->createModel();

        $retrievedModel = $this->newModelQuery($model)->where(
            $model->getAuthIdentifierName(),
            $identifier
        )->first();

        if (!$retrievedModel) {
            return null;
        }

        $rememberToken = $retrievedModel->getRememberToken();

        return $rememberToken && hash_equals($rememberToken, $token) ? $retrievedModel : null;
    }

    public function updateRememberToken(Authenticatable $user, #[SensitiveParameter] $token): void
    {
        $user->setRememberToken($token);

        $timestamps = $user->timestamps;

        $user->timestamps = false;

        $user->save();

        $user->timestamps = $timestamps;
    }

    public function retrieveByCredentials(#[SensitiveParameter] array $credentials)
    {
        return null;
    }

    public function validateCredentials(Authenticatable $user, #[SensitiveParameter] array $credentials)
    {
        return true;
    }

    public function rehashPasswordIfRequired(Authenticatable $user, #[SensitiveParameter] array $credentials, bool $force = false)
    {
        return false;
    }

    public function createModel(): User
    {
        return $this->user;
    }

    protected function newModelQuery($model = null)
    {
        return $model === null
            ? $this->createModel()->newQuery()
            : $model->newQuery();
    }

    public function retrieveByKeycloakToken(array $tokenData)
    {
        return $this->keycloakService->getOrCreateUser($tokenData);
    }

    public function resolveAuthController(): AuthControllerStrategy&AuthControllerRunStrategy
    {
        return resolve(KeycloakControllerStrategy::class);
    }
}
