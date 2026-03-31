<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Enums;

//todo: check need and delete
enum ExternalRoleSource: int
{
    case LDAP = 1;
    case KEYCLOAK = 2;


    public function name(): string
    {
        return match ($this) {
            self::LDAP => __('LDAP'),
            self::KEYCLOAK => __('KEYCLOAK'),
        };
    }
}
