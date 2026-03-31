<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Services;

use Exception;
use Illuminate\Database\Connection;
use Illuminate\Log\Logger;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Orchid\Platform\Dashboard;
use Orchid\Platform\Models\Role;
use Str;
use Tech\Auth\Platform\Exceptions\UserHasNotAnyRole;
use Tech\Auth\Platform\Models\User;

class KeycloakService
{
    public function __construct(
        protected User $user,
        protected Role $role,
        protected Logger $logger,
        protected Connection $dbConnection,
        protected Str $str,
        protected Dashboard $dashboard
    ) {
        $this->logger->withContext([
            'service' => static::class,
        ]);
    }

    public function getOrCreateUser(array $tokenData): ?User
    {
        try {
            $keycloakUser = $this->getKeycloakUser($tokenData['access_token']);
            $user = $this->dbConnection->transaction(fn () => $this->findOrCreateUser($keycloakUser));

            if ($user) {
                $this->updateRolesUserFromKeycloak($user, $keycloakUser, $tokenData['access_token']);
            }

            return $user;
        } catch (Exception $e) {
            $this->logger->error('Keycloak auth error: '.$e->getMessage());
            return null;
        }
    }

    protected function getKeycloakUser(string $accessToken): SocialiteUser
    {
        return Socialite::driver('keycloak')->userFromToken($accessToken);
    }

    protected function findOrCreateUser(SocialiteUser $keycloakUser): User
    {
        // Сначала ищем по keycloak_id (приоритетный поиск)
        $user = $this->user->where('keycloak_id', $keycloakUser->getId())->first();

        if ($user) {
            $this->updateUser($user, $keycloakUser);
            return $user;
        }

        // Если не найден по keycloak_id, ищем по email, но только если keycloak_id пустой
        // Это нужно для связывания существующих пользователей без keycloak_id
        $user = $this->user->where('email', $keycloakUser->getEmail())
            ->whereNull('keycloak_id')
            ->first();

        if ($user) {
            $this->updateUser($user, $keycloakUser);
            return $user;
        }

        return $this->createUser($keycloakUser);
    }

    protected function createUser(SocialiteUser $keycloakUser): User
    {
        $user = $this->user->create([
            'keycloak_id' => $keycloakUser->getId(),
            'name' => $keycloakUser->getName() ?? $keycloakUser->getNickname(),
            'email' => $keycloakUser->getEmail(),
            'password' => bcrypt(Str::password()),
        ]);

        $this->logger->info('Keycloak user created', [
            'id' => $user->getKey(),
            'keycloak_id' => $user->getAttribute('keycloak_id'),
        ]);

        return $user;
    }

    protected function updateUser(User $user, SocialiteUser $keycloakUser): void
    {
        $user->update([
            'keycloak_id' => $keycloakUser->getId(),
            'name' => $keycloakUser->getName() ?? $keycloakUser->getNickname(),
            'email' => $keycloakUser->getEmail(),
        ]);
    }

    /**
     * @throws UserHasNotAnyRole
     */
    private function updateRolesUserFromKeycloak(User $user, SocialiteUser $keycloakUser, string $accessToken): void
    {
        if ($rolesId = $this->getOrCreateRoles($keycloakUser, $accessToken)) {
            $user->replaceRoles($rolesId);
            return;
        }

        if (!empty($user->getAttribute('permissions'))) {
            return;
        }

        $this->logger->info('User has not any role: ', [
            'id' => $user->getKey(),
            'keycloak_id' => $user->getAttribute('keycloak_id'),
        ]);

        throw new UserHasNotAnyRole('User '.$user->getAttribute('email').' has not any role');
    }

    protected function getOrCreateRoles(SocialiteUser $keycloakUser, string $accessToken): array
    {
        $roles = $this->extractRoles($keycloakUser, $accessToken);

        if (empty($roles)) {
            return [];
        }

        return $this->getOrCreateRoleIds($roles);
    }

    protected function extractRoles(SocialiteUser $keycloakUser, string $accessToken): array
    {
        $roles = [];
        $tokenPayload = null;

        // Сначала пытаемся получить роли из SocialiteUser (может быть уже декодировано Socialite)
        if (isset($keycloakUser->user['roles']) && is_array($keycloakUser->user['roles'])) {
            $roles = array_merge($roles, $keycloakUser->user['roles']);
        }

        // Fallback: пытаемся получить роли из realm_access.roles в SocialiteUser (для обратной совместимости)
        if (empty($roles) && isset($keycloakUser?->user['realm_access']['roles'])) {
            $roles = array_merge($roles, $keycloakUser->user['realm_access']['roles']);
        }

        // Если роли не найдены в SocialiteUser, декодируем JWT токен напрямую
        // Это нужно, потому что Socialite может не предоставлять доступ к полю "roles" напрямую
        if (empty($roles)) {
            $tokenPayload = $this->decodeJwtToken($accessToken);
            
            // Ищем роли в поле "roles" на верхнем уровне (как требует заказчик)
            if ($tokenPayload && isset($tokenPayload['roles']) && is_array($tokenPayload['roles'])) {
                $roles = array_merge($roles, $tokenPayload['roles']);
            }
            
            // Также проверяем realm_access.roles в декодированном токене
            if (empty($roles) && isset($tokenPayload['realm_access']['roles']) && is_array($tokenPayload['realm_access']['roles'])) {
                $roles = array_merge($roles, $tokenPayload['realm_access']['roles']);
            }
        }

        return array_unique(array_map(static fn ($role) => $role, $roles));
    }

    /**
     * Декодирует JWT токен без проверки подписи (только для чтения payload)
     */
    protected function decodeJwtToken(string $token): ?array
    {
        try {
            $parts = explode('.', $token);
            if (count($parts) !== 3) {
                return null;
            }

            $payload = $parts[1];
            // Декодируем base64url: заменяем символы и добавляем padding если нужно
            $payload = str_replace(['-', '_'], ['+', '/'], $payload);
            
            // Добавляем padding для base64 (base64url может не иметь padding)
            $remainder = strlen($payload) % 4;
            if ($remainder) {
                $paddingLength = 4 - $remainder;
                $payload .= str_repeat('=', $paddingLength);
            }
            
            $payload = base64_decode($payload, true);

            if ($payload === false) {
                return null;
            }

            $decoded = json_decode($payload, true);

            return is_array($decoded) ? $decoded : null;
        } catch (Exception $e) {
            $this->logger->warning('Failed to decode JWT token', [
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    protected function getOrCreateRoleIds(array $slugs): array
    {
        $roles = $this->role::query()
            ->whereIn('keycloak_role_name', $slugs)
            ->pluck('id')
            ->filter()
            ->unique()
            ->toArray();

        return $roles ?? [];
    }
}
