<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Models;

use LdapRecord\Laravel\Auth\AuthenticatesWithLdap;
use LdapRecord\Laravel\Auth\HasLdapUser;
use Orchid\Filters\Types\Like;
use Orchid\Filters\Types\Where;
use Orchid\Filters\Types\WhereDateStartEnd;
use Orchid\Platform\Models\User as Authenticatable;
use Tech\Auth\Platform\Platform\Presenters\UserPresenter;

/**
 * @mixin IdeHelperUser
 */
final class User extends Authenticatable
{
    use AuthenticatesWithLdap;
    use HasLdapUser;

    public string $guidKey = 'guid';
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'guid',
        'password',
        'keycloak_id',
    ];

    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'permissions',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'permissions'          => 'array',
        'email_verified_at'    => 'datetime',
    ];

    /**
     * The attributes for which you can use filters in url.
     *
     * @var array<string, string>
     */
    protected $allowedFilters = [
        'id'         => Where::class,
        'name'       => Like::class,
        'email'      => Like::class,
        'updated_at' => WhereDateStartEnd::class,
        'created_at' => WhereDateStartEnd::class,
    ];

    /**
     * The attributes for which can use sort in url.
     *
     * @var list<string>
     */
    protected $allowedSorts = [
        'id',
        'name',
        'email',
        'updated_at',
        'created_at',
    ];

    public function presenter(): UserPresenter
    {
        return new UserPresenter($this);
    }

    public function getAddedRoles(array $newRoleIds): array
    {
        $currentRoleIds = $this->getRoles()->pluck('id')->toArray();

        return array_diff($newRoleIds, $currentRoleIds);
    }

    public function getRemovedRoles(array $newRoleIds): array
    {
        $currentRoleIds = $this->getRoles()->pluck('id')->toArray();

        return array_diff($currentRoleIds, $newRoleIds);
    }

    public function isExternalUser(): bool
    {
        return $this->getAttribute('guid') !== null || $this->getAttribute('keycloak_id') !== null;
    }
}
