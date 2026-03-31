<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Services;

use Hash;
use Illuminate\Database\Connection;
use Illuminate\Log\Logger;
use LdapRecord\Laravel\LdapUserAuthenticator;
use LdapRecord\Models\Model;
use Orchid\Platform\Dashboard;
use Orchid\Platform\Models\Role;
use Str;
use Tech\Auth\Platform\Exceptions\UserHasNotAnyRole;
use Tech\Auth\Platform\Ldap\User as LdapUser;
// Для локальной разработки
//use LdapRecord\Models\OpenLDAP\User as LdapUser;
use Tech\Auth\Platform\Models\User as EloquentUser;
use Throwable;

class LdapService
{
    /** @var array<string, ?Model> */
    private array $cachedLdapUsers = [];

    public function __construct(
        protected LdapUserAuthenticator  $authenticator,
        protected LdapUser               $ldapUser,
        protected EloquentUser           $eloquentUser,
        protected Role                   $role,
        protected Logger                 $logger,
        protected Connection             $dbConnection,
        protected Str                    $str,
        protected Dashboard              $dashboard
    ) {
        $this->logger->withContext([
            'service' => static::class,
        ]);
    }

    public function authenticate(string $login, string $password): bool
    {
        $ldapUser = $this->findLdapUserByLogin($login);

        if (!$ldapUser) {
            return false;
        }

        return $this->authenticator->attempt($ldapUser, $password);
    }

    public function findLdapUserByLogin(string $login): ?Model
    {
        if (array_key_exists($login, $this->cachedLdapUsers)) {
            return $this->cachedLdapUsers[$login];
        }

        $searchAttributes = config('ldap.user_search.attributes', ['sAMAccountName', 'mail', 'userPrincipalName', 'cn']);

        if (empty($searchAttributes) || !is_array($searchAttributes)) {
            $searchAttributes = ['sAMAccountName', 'mail', 'userPrincipalName', 'cn'];
        }

        $searchAttributes = array_filter($searchAttributes, static fn ($attr) => !empty(mb_trim((string)$attr)));

        if (empty($searchAttributes)) {
            $searchAttributes = ['sAMAccountName', 'mail', 'userPrincipalName', 'cn'];
            $this->logger->warning('LDAP search attributes were empty, using defaults', [
                'defaultAttributes' => $searchAttributes,
            ]);
        }

        $this->logger->info('Searching LDAP user by login', [
            'login' => $login,
            'objectClasses' => method_exists($this->ldapUser, 'getObjectClasses')
                ? $this->ldapUser->getObjectClasses()
                : [],
            'searchAttributes' => $searchAttributes,
        ]);

        try {
            $query = $this->ldapUser->newQuery();

            $ldapUser = $query->orFilter(static function ($q) use ($login, $searchAttributes): void {
                $first = true;
                foreach ($searchAttributes as $attribute) {
                    if (empty($attribute)) {
                        continue;
                    }

                    if ($first) {
                        $q->where($attribute, $login);
                        $first = false;
                    } else {
                        $q->orWhere($attribute, $login);
                    }
                }
            })->first();
        } catch (Throwable $e) {
            $this->logger->info("Can't contact LDAP server");
            return null;
        }

        if ($ldapUser) {
            $this->logger->info('LDAP user found', [
                'login' => $login,
                'dn' => $ldapUser->getDn(),
                'guid' => $this->convertGuidToString($ldapUser),
                'sAMAccountName' => $ldapUser->getFirstAttribute('sAMAccountName'),
                'mail' => $ldapUser->getFirstAttribute('mail'),
                'userPrincipalName' => $ldapUser->getFirstAttribute('userPrincipalName'),
            ]);
        } else {
            $this->logger->warning('LDAP user not found', [
                'login' => $login,
                'searched_attributes' => $searchAttributes,
            ]);
        }

        return $this->rememberLdapUser($login, $ldapUser);
    }

    /**
     * @throws Throwable
     */
    private function createUserFromLdap(
        LdapUser $ldapUser,
        array $attributeMap,
        bool $syncPasswords,
        string $passwordColumn
    ) {
        $passwordAttribute = $attributeMap['password'] ?? null;
        unset($attributeMap['password']);

        $attributes = $this->mapAttributesFromLdap($ldapUser, $attributeMap);

        // Очищаем все атрибуты от невалидных UTF-8 последовательностей
        foreach ($attributes as $key => $value) {
            if (is_string($value)) {
                $attributes[$key] = $this->sanitizeUtf8($value) ?? $value;
            }
        }

        // guid ВСЕГДА устанавливается через convertGuidToString(), чтобы избежать сохранения бинарных данных
        $attributes['guid'] = $this->convertGuidToString($ldapUser);
        $attributes['name'] ??= $this->getUserName($ldapUser);
        $attributes['email'] ??= $this->getUserEmail($ldapUser);
        $attributes[$passwordColumn] = Hash::make(
            $this->getNewPassword($ldapUser, $passwordAttribute, $syncPasswords)
        );

        $eloquentUser = $this->eloquentUser->create($attributes);

        if (!$eloquentUser?->exists) {
            $this->logger->info('User not created from ldap in db: '.$this->convertGuidToString($ldapUser));
            return null;
        }

        $this->logger->info('User created db: '.$eloquentUser->getKey());
        return $eloquentUser;
    }

    private function getUserName(LdapUser $ldapUser): string
    {
        $name = $ldapUser->getFirstAttribute('displayName')
            ?? $ldapUser->getFirstAttribute('cn')
            ?? $ldapUser->getFirstAttribute('sAMAccountName')
            ?? null;

        if ($name !== null) {
            return $this->sanitizeUtf8($name) ?? $this->generateFallbackName($ldapUser);
        }

        return $this->generateFallbackName($ldapUser);
    }

    private function getUserEmail(LdapUser $ldapUser): string
    {
        $defaultDomain = (string)config('ldap.user_search.default_email_domain', '@tmp.ru');

        $defaultDomain = mb_ltrim($defaultDomain, '@');
        if ($defaultDomain !== '') {
            $defaultDomain = '@'.$defaultDomain;
        }

        $mail = $ldapUser->getFirstAttribute('mail');
        if ($mail !== null) {
            return $this->sanitizeUtf8($mail) ?? sprintf('%s%s', Str::slug($ldapUser->getDn()), $defaultDomain);
        }

        $userPrincipalName = $ldapUser->getFirstAttribute('userPrincipalName');
        if ($userPrincipalName !== null) {
            return $this->sanitizeUtf8($userPrincipalName) ?? sprintf('%s%s', Str::slug($ldapUser->getDn()), $defaultDomain);
        }

        $sAMAccountName = $ldapUser->getFirstAttribute('sAMAccountName');
        if (!empty($sAMAccountName)) {
            $sanitized = $this->sanitizeUtf8($sAMAccountName);
            return $sanitized !== null ? $sanitized.$defaultDomain : sprintf('%s%s', Str::slug($ldapUser->getDn()), $defaultDomain);
        }

        return sprintf('%s%s', Str::slug($ldapUser->getDn()), $defaultDomain);
    }

    private function generateFallbackName(LdapUser $ldapUser): string
    {
        $this->logger->info('Fallback name was generated for user: '.$this->convertGuidToString($ldapUser));

        $uid = $ldapUser->getFirstAttribute('uid');
        if (!empty($uid)) {
            return $this->sanitizeUtf8($uid) ?? 'LDAP_User';
        }

        $guid = $this->convertGuidToString($ldapUser);
        if (!empty($guid)) {
            return 'User_'.mb_substr($guid, 0, 8);
        }

        return 'LDAP_User';
    }

    /**
     * @throws UserHasNotAnyRole
     */
    private function updateRolesEloquentUserFromLdap(EloquentUser $eloquentUser, LdapUser $ldapUser): void
    {
        $rolesId = $this->getOrCreateRoles($ldapUser);

        if (!empty($rolesId)) {
            $this->logger->info('Updating user roles from LDAP', [
                'user_id' => $eloquentUser->getKey(),
                'user_email' => $eloquentUser->getAttribute('email'),
                'role_ids' => $rolesId,
                'ldap_guid' => $this->convertGuidToString($ldapUser),
            ]);

            $eloquentUser->replaceRoles($rolesId);

            $this->logger->info('User roles updated successfully', [
                'user_id' => $eloquentUser->getKey(),
                'assigned_role_ids' => $rolesId,
            ]);

            return;
        }

        // Если ролей нет, но у пользователя есть прямые permissions - разрешаем вход
        if (!empty($eloquentUser->getAttribute('permissions'))) {
            $this->logger->info('User has no LDAP roles but has direct permissions', [
                'user_id' => $eloquentUser->getKey(),
                'user_email' => $eloquentUser->getAttribute('email'),
            ]);
            return;
        }

        $this->logger->error('User has no roles and no permissions', [
            'user_id' => $eloquentUser->getKey(),
            'user_email' => $eloquentUser->getAttribute('email'),
            'ldap_guid' => $this->convertGuidToString($ldapUser),
        ]);

        throw new UserHasNotAnyRole('User has not any role');
    }

    private function getNewPassword(LdapUser $ldapUser, ?string $attribute, bool $syncPasswords): string
    {
        if ($syncPasswords && $attribute) {
            $value = $this->getAttributeValue($ldapUser, $attribute);
            if (!empty($value)) {
                return $value;
            }
        }

        $password = $ldapUser->getAttribute('userpassword');
        return empty($password) ? Str::password() : (string)reset($password);
    }

    private function getOrCreateRoles(LdapUser $ldapUser): array
    {
        $slugs = $this->parseMemberOf($ldapUser);

        if (empty($slugs)) {
            $this->logger->info('No LDAP groups CN found for role mapping', [
                'user_guid' => $this->convertGuidToString($ldapUser),
            ]);
            return [];
        }

        // Дополнительная фильтрация пустых значений перед запросом
        $slugs = array_filter($slugs, static fn ($slug) => !empty($slug) && mb_trim((string)$slug) !== '');

        if (empty($slugs)) {
            $this->logger->warning('All LDAP groups CN were filtered out as empty', [
                'user_guid' => $this->convertGuidToString($ldapUser),
            ]);
            return [];
        }

        $this->logger->info('Searching roles by LDAP group CN', [
            'searching_cn' => $slugs,
            'user_guid' => $this->convertGuidToString($ldapUser),
        ]);

        $roles = $this->role::query()
            ->whereIn('ldap_group_cn', $slugs)
            ->get();

        $roleIds = $roles->pluck('id')->filter()->unique()->toArray();
        $foundRoleNames = $roles->pluck('name')->toArray();

        if (empty($roleIds)) {
            // Получаем все существующие ldap_group_cn для диагностики
            $existingLdapGroups = $this->role::query()
                ->whereNotNull('ldap_group_cn')
                ->pluck('ldap_group_cn')
                ->filter()
                ->toArray();

            $this->logger->warning('No roles found for LDAP groups CN', [
                'searched_cn' => $slugs,
                'existing_ldap_group_cn' => $existingLdapGroups,
                'user_guid' => $this->convertGuidToString($ldapUser),
                'hint' => 'Check if ldap_group_cn in roles table matches CN from AD groups',
            ]);
        } else {
            $this->logger->info('Roles found and mapped for LDAP user', [
                'found_roles' => $foundRoleNames,
                'role_ids' => $roleIds,
                'mapped_from_cn' => $slugs,
                'user_guid' => $this->convertGuidToString($ldapUser),
            ]);
        }

        return $roleIds;
    }

    private function parseMemberOf(LdapUser $ldapUser): array
    {
        $roleField = config('ldap.role_field', 'memberOf');
        $memberOfGroups = $ldapUser->getAttribute($roleField, []);

        if (empty($memberOfGroups)) {
            $this->logger->info('LDAP user has no groups in memberOf attribute', [
                'role_field' => $roleField,
                'user_guid' => $this->convertGuidToString($ldapUser),
            ]);
            return [];
        }

        $this->logger->debug('LDAP user groups from AD', [
            'role_field' => $roleField,
            'raw_groups' => $memberOfGroups,
            'groups_count' => count($memberOfGroups),
        ]);

        $slugs = array_map(function ($dn) {
            // Очищаем DN от невалидных UTF-8 последовательностей
            $dn = $this->sanitizeUtf8($dn) ?? $dn;

            // Пытаемся извлечь CN из DN
            if (preg_match('/cn=([^,]+)/i', $dn, $matches)) {
                $cn = mb_trim($matches[1]);
                // Очищаем CN от возможных невалидных символов
                $cn = $this->sanitizeUtf8($cn) ?? $cn;
                return $cn;
            }

            // Если CN не найден, возвращаем полный DN (очищенный)
            return $dn;
        }, $memberOfGroups);

        // Фильтруем пустые значения (null, пустые строки, пробелы)
        $filteredSlugs = array_filter($slugs, static fn ($slug) => !empty($slug) && mb_trim((string)$slug) !== '');

        $this->logger->info('LDAP groups CN extracted', [
            'extracted_cn' => $filteredSlugs,
            'extracted_count' => count($filteredSlugs),
            'raw_dn_count' => count($memberOfGroups),
        ]);

        return $filteredSlugs;
    }

    /**
     * @throws Throwable
     */
    public function getOrCreateEloquentUserByLogin(string $login, array $options = []): ?EloquentUser
    {
        $options = array_merge([
            'sync_attributes' => [],
            'sync_existing' => [],
            'sync_passwords' => true,
            'password_column' => 'password',
        ], $options);

        /** @var array<string, string> $attributeMap */
        $attributeMap = $options['sync_attributes'];
        /** @var array<string, string> $syncExisting */
        $syncExisting = $options['sync_existing'];
        $syncPasswords = (bool)$options['sync_passwords'];
        $passwordColumn = (string)$options['password_column'];

        $ldapUser = $this->findLdapUserByLogin($login);

        if (!$ldapUser) {
            $this->logger->info('Not Found user from ad: '.$login);
            return null;
        }

        $ldapGuid = $this->convertGuidToString($ldapUser);
        $this->logger->info('Found user from AD', [
            'login' => $login,
            'ldap_guid' => $ldapGuid,
            'ldap_dn' => $ldapUser->getDn(),
        ]);

        return $this->dbConnection->transaction(function () use (
            $ldapUser,
            $attributeMap,
            $syncExisting,
            $syncPasswords,
            $passwordColumn,
            $login,
            $ldapGuid
        ) {
            $eloquentUser = $this->resolveExistingEloquentUser($ldapUser, $syncExisting)
                ?? $this->createUserFromLdap($ldapUser, $attributeMap, $syncPasswords, $passwordColumn);

            if (!$eloquentUser) {
                $this->logger->error('Failed to create or find user in database', [
                    'login' => $login,
                    'ldap_guid' => $ldapGuid,
                ]);
                return null;
            }

            $isNewUser = $eloquentUser->wasRecentlyCreated;
            $this->logger->info($isNewUser ? 'New user created from LDAP' : 'Existing user found in database', [
                'user_id' => $eloquentUser->getKey(),
                'user_email' => $eloquentUser->getAttribute('email'),
                'ldap_guid' => $ldapGuid,
                'is_new' => $isNewUser,
            ]);

            $this->updateRolesEloquentUserFromLdap($eloquentUser, $ldapUser);

            return $eloquentUser;
        });
    }

    public function findEloquentUserByGuid(string $guid)
    {
        return $this->eloquentUser->where('guid', $guid)->first();
    }

    private function mapAttributesFromLdap(LdapUser $ldapUser, array $attributeMap): array
    {
        $result = [];

        foreach ($attributeMap as $column => $attribute) {
            if ($column === 'password' || $column === 'guid') {
                continue;
            }

            $value = $this->getAttributeValue($ldapUser, $attribute);
            if ($value !== null) {
                $result[$column] = $value;
            }
        }

        return $result;
    }

    private function getAttributeValue(LdapUser $ldapUser, string|array|null $attribute): ?string
    {
        if ($attribute === null) {
            return null;
        }

        if (is_array($attribute)) {
            foreach ($attribute as $attr) {
                $value = $this->getAttributeValue($ldapUser, $attr);
                if ($value !== null) {
                    return $value;
                }
            }
            return null;
        }

        $value = $ldapUser->getFirstAttribute($attribute);

        return $value !== null ? $this->sanitizeUtf8($value) : null;
    }

    /**
     * Очищает строку от невалидных UTF-8 последовательностей
     * для безопасной вставки в PostgreSQL
     *
     * @param string|null $value Исходная строка
     * @return string|null Очищенная строка или null если входное значение null
     */
    private function sanitizeUtf8(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $originalValue = $value;
        $originalLength = mb_strlen($value);

        // Проверяем и исправляем кодировку
        if (!mb_check_encoding($value, 'UTF-8')) {
            // Пытаемся исправить невалидные последовательности
            $value = mb_convert_encoding($value, 'UTF-8', 'UTF-8');
        }

        // Дополнительная очистка через iconv (более строгая)
        // @iconv - оператор @ подавляет предупреждения PHP
        // iconv - стандартная PHP функция для конвертации кодировок
        // UTF-8//IGNORE - флаг игнорирует невалидные последовательности байтов
        // Функция доступна если установлено расширение iconv (обычно есть в PHP по умолчанию)
        if (function_exists('iconv')) {
            $sanitized = @iconv('UTF-8', 'UTF-8//IGNORE', $value);

            if ($sanitized === false) {
                $this->logger->warning('Failed to sanitize UTF-8 string from LDAP using iconv', [
                    'original_length' => $originalLength,
                    'preview' => mb_substr($originalValue, 0, 50),
                ]);
                // Fallback: используем mb_convert_encoding с игнорированием ошибок
                $sanitized = mb_convert_encoding($value, 'UTF-8', 'UTF-8');
            }
        } else {
            // Fallback если iconv недоступен (маловероятно, но на всякий случай)
            $this->logger->warning('iconv extension not available, using mb_convert_encoding fallback');
            $sanitized = mb_convert_encoding($value, 'UTF-8', 'UTF-8');
        }

        // Финальная проверка валидности UTF-8
        if (!mb_check_encoding($sanitized, 'UTF-8')) {
            // Если все еще невалидно, удаляем невалидные байты через фильтр
            $sanitized = filter_var($sanitized, FILTER_UNSAFE_RAW, FILTER_FLAG_STRIP_LOW | FILTER_FLAG_STRIP_HIGH);
            $this->logger->warning('UTF-8 string still invalid after sanitization, used filter_var fallback');
        }

        return $sanitized;
    }

    private function resolveExistingEloquentUser(LdapUser $ldapUser, array $syncExisting): ?EloquentUser
    {
        $guid = $this->convertGuidToString($ldapUser);

        // Сначала ищем по guid (самый надежный способ)
        if ($guid !== null) {
            $eloquentUser = $this->findEloquentUserByGuid($guid);
            if ($eloquentUser) {
                return $eloquentUser;
            }
        }

        // Если не нашли по guid, ищем по sync_existing (обычно email)
        foreach ($syncExisting as $column => $attribute) {
            $value = $this->getAttributeValue($ldapUser, $attribute);
            if (empty($value)) {
                continue;
            }

            $found = $this->eloquentUser->where($column, $value)->first();
            if (!$found) {
                continue;
            }

            // Если нашли пользователя по email, но у него нет guid или guid не совпадает - обновляем
            // Это может быть случай, когда guid был сохранен неправильно при первой авторизации
            $existingGuid = $found->getAttribute('guid');
            if ($existingGuid === null || ($guid !== null && $existingGuid !== $guid)) {
                $this->logger->info('Updating user GUID', [
                    'user_id' => $found->getKey(),
                    'email' => $found->getAttribute('email'),
                    'old_guid' => $existingGuid,
                    'new_guid' => $guid,
                ]);
                $found->forceFill(['guid' => $guid])->save();
            }

            return $found;
        }

        return null;
    }

    private function rememberLdapUser(string $login, ?Model $ldapUser): ?Model
    {
        $this->cachedLdapUsers[$login] = $ldapUser;

        return $ldapUser;
    }

    private function convertGuidToString(LdapUser $ldapUser): ?string
    {
        $guid = $ldapUser->getObjectGuid();

        if (empty($guid)) {
            return null;
        }

        // getObjectGuid() возвращает binary данные (16 байт), используем strlen() для байтов
        // php-cs-fixer:ignore-next-line - strlen() нужен для бинарных данных, не mb_strlen()
        $guidLength = strlen($guid);

        // Логируем для отладки только в dev окружении
        if (config('app.debug')) {
            $this->logger->debug('Converting GUID', [
                'guid_length' => $guidLength,
                'is_binary' => !mb_check_encoding($guid, 'UTF-8'),
                'hex_preview' => bin2hex(substr($guid, 0, min(4, $guidLength))),
            ]);
        }

        // Если GUID уже в формате UUID с дефисами (36 символов) - это строка
        if (is_string($guid) && preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $guid)) {
            return mb_strtolower($guid);
        }

        // Если GUID в hex формате без дефисов (32 символа) - это строка
        if (is_string($guid) && preg_match('/^[0-9a-f]{32}$/i', $guid)) {
            // Форматируем с дефисами
            return sprintf(
                '%s-%s-%s-%s-%s',
                substr($guid, 0, 8),
                substr($guid, 8, 4),
                substr($guid, 12, 4),
                substr($guid, 16, 4),
                substr($guid, 20, 12)
            );
        }

        // Если это binary данные (16 байт), конвертируем в UUID формат
        if ($guidLength !== 16) {
            $this->logger->warning('Invalid GUID length from LDAP', [
                'guid_length' => $guidLength,
                'expected' => 16,
                'hex_preview' => bin2hex(substr($guid, 0, min(16, $guidLength))),
            ]);
            return null;
        }

        // Конвертируем binary в hex
        $hex = bin2hex($guid);

        // php-cs-fixer:ignore-next-line - strlen() нужен для проверки длины hex строки в байтах
        if (strlen($hex) !== 32 || !ctype_xdigit($hex)) {
            $this->logger->warning('Invalid hex conversion of GUID', [
                // php-cs-fixer:ignore-next-line - strlen() нужен для длины hex строки в байтах
                'hex_length' => strlen($hex),
                'is_hex' => ctype_xdigit($hex),
            ]);
            return null;
        }

        // Формируем UUID с учетом little-endian порядка для первых трех групп (специфика AD)
        // Группы: 4 байта (LE) - 2 байта (LE) - 2 байта (LE) - 2 байта (BE) - 6 байт (BE)
        $uuid = sprintf(
            '%s%s%s%s-%s%s-%s%s-%s%s-%s%s%s%s%s%s',
            // Первая группа (4 байта): переворачиваем порядок
            $hex[6],
            $hex[7],
            $hex[4],
            $hex[5],
            $hex[2],
            $hex[3],
            $hex[0],
            $hex[1],
            // Вторая группа (2 байта): переворачиваем порядок
            $hex[10],
            $hex[11],
            $hex[8],
            $hex[9],
            // Третья группа (2 байта): переворачиваем порядок
            $hex[14],
            $hex[15],
            $hex[12],
            $hex[13],
            // Четвертая группа (2 байта): оставляем как есть (big-endian)
            $hex[16],
            $hex[17],
            // Пятая группа (6 байт): оставляем как есть (big-endian)
            $hex[18],
            $hex[19],
            $hex[20],
            $hex[21],
            $hex[22],
            $hex[23],
            $hex[24],
            $hex[25],
            $hex[26],
            $hex[27],
            $hex[28],
            $hex[29],
            $hex[30],
            $hex[31]
        );

        $this->logger->debug('GUID converted from binary to UUID', [
            'binary_hex' => $hex,
            'uuid' => $uuid,
        ]);

        return mb_strtolower($uuid);
    }
}
