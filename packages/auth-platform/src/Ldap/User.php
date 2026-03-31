<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Ldap;

//Данный класс для локальной разработки не нужен
use Illuminate\Contracts\Auth\Authenticatable;
use LdapRecord\Models\Concerns\CanAuthenticate;
use LdapRecord\Models\ActiveDirectory\User as LdapUserModel;

final class User extends LdapUserModel implements Authenticatable
{
    use CanAuthenticate;

    /**
     * Active Directory использует objectGUID
     * LdapRecord автоматически конвертирует binary GUID в строку
     */
    protected string $guidKey = 'objectguid';

    /**
     * Классы объектов для Active Directory
     *
     * В AD пользователи имеют основной класс 'user'.
     * Остальные классы (organizationalPerson, person, top) наследуются автоматически.
     */
    /** @var list<string> */
    public static array $objectClasses = [
        'user',
    ];
}
