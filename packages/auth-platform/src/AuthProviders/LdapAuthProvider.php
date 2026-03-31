<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\AuthProviders;

use Arr;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use LdapRecord\Auth\BindException;
use LdapRecord\LdapRecordException;
use Log;
use SensitiveParameter;
use Tech\Auth\Platform\Models\User;
use Tech\Auth\Platform\Services\ControllerStrategy\AuthControllerRunStrategy;
use Tech\Auth\Platform\Services\ControllerStrategy\AuthControllerStrategy;
use Tech\Auth\Platform\Services\ControllerStrategy\LdapControllerStrategy;
use Tech\Auth\Platform\Services\LdapService;

class LdapAuthProvider implements UserProvider
{
    public function __construct(
        protected LdapService $ldapService,
        protected User $user,
        protected array $databaseConfig = [],
    ) {
        $this->databaseConfig = array_merge([
            'sync_attributes' => [],
            'sync_existing' => [],
            'sync_passwords' => true,
            'password_column' => 'password',
        ], $this->databaseConfig);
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
        try {
            $res = $this->ldapService->authenticate($credentials['login_cn'], $credentials['password']);
        } catch (BindException $e) {
            Log::error('LDAP bind failed: Invalid service credentials');
            return null;
        } catch (LdapRecordException $e) {
            Log::warning('LDAP authenticate failed:'.$e->getMessage());
            return null;
        }

        if (!$res) {
            $params = Arr::get(config('auth.providers'), 'users');
            $eloquentProvider = new EloquentUserProvider(app('hash'), $params['model']);
            $eloquentUser = $eloquentProvider->retrieveByCredentials(['email' => $credentials['login_cn'], 'password' => $credentials['password']]);

            if ($eloquentUser) {
                return $eloquentUser;
            }

            return null;
        }

        return $this->ldapService->getOrCreateEloquentUserByLogin(
            $credentials['login_cn'],
            $this->databaseConfig
        );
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

    public function resolveAuthController(): AuthControllerStrategy&AuthControllerRunStrategy
    {
        return resolve(LdapControllerStrategy::class);
    }
}
