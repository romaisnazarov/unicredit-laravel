<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Orchid\Platform\Models\Role;

return new class () extends Migration {
    public function up(): void
    {
        Role::insert([
            [
                'name' => 'Контент-менеджер',
                'slug' => 'сontent-manager',
                'permissions' => collect(
                    [
                        'platform.index' => true,
                        'platform.systems.roles' => false,
                        'platform.systems.users' => false,
                        'platform.systems.history' => true,
                        'platform.systems.atm.list' => true,
                        'platform.systems.currency' => true,
                        'platform.systems.atm.create' => true,
                        'platform.systems.atm.delete' => true,
                        'platform.systems.atm.update' => true,
                        'platform.systems.attachment' => true,
                        'platform.systems.monitoring' => true,
                        'platform.systems.content.list' => true,
                        'platform.systems.warning.list' => true,
                        'platform.systems.currency.list' => true,
                        'platform.systems.content.active' => true,
                        'platform.systems.content.create' => true,
                        'platform.systems.content.delete' => true,
                        'platform.systems.content.update' => true,
                        'platform.systems.external.roles' => false,
                        'platform.systems.warning.active' => true,
                        'platform.systems.warning.create' => true,
                        'platform.systems.warning.delete' => true,
                        'platform.systems.warning.update' => true,
                        'platform.systems.monitoring.list' => true
                    ]
                )
            ],
            [
                'name' => 'Контрибьютер',
                'slug' => 'сontributor',
                'permissions' => collect(
                    [
                        'platform.index' => true,
                        'platform.systems.roles' => false,
                        'platform.systems.users' => false,
                        'platform.systems.history' => true,
                        'platform.systems.atm.list' => true,
                        'platform.systems.currency' => true,
                        'platform.systems.atm.create' => true,
                        'platform.systems.atm.delete' => true,
                        'platform.systems.atm.update' => true,
                        'platform.systems.attachment' => true,
                        'platform.systems.monitoring' => true,
                        'platform.systems.content.list' => false,
                        'platform.systems.warning.list' => false,
                        'platform.systems.currency.list' => false,
                        'platform.systems.content.active' => true,
                        'platform.systems.content.create' => true,
                        'platform.systems.content.delete' => true,
                        'platform.systems.content.update' => true,
                        'platform.systems.external.roles' => false,
                        'platform.systems.warning.active' => true,
                        'platform.systems.warning.create' => true,
                        'platform.systems.warning.delete' => true,
                        'platform.systems.warning.update' => true,
                        'platform.systems.monitoring.list' => true
                    ]
                )
            ],
            [
                'name' => 'Read Only',
                'slug' => 'read-only',
                'permissions' => collect(
                    [
                        'platform.index' => true,
                        'platform.systems.roles' => false,
                        'platform.systems.users' => false,
                        'platform.systems.history' => false,
                        'platform.systems.atm.list' => false,
                        'platform.systems.currency' => false,
                        'platform.systems.atm.create' => false,
                        'platform.systems.atm.delete' => false,
                        'platform.systems.atm.update' => false,
                        'platform.systems.attachment' => false,
                        'platform.systems.monitoring' => false,
                        'platform.systems.content.list' => true,
                        'platform.systems.warning.list' => true,
                        'platform.systems.currency.list' => true,
                        'platform.systems.content.active' => false,
                        'platform.systems.content.create' => false,
                        'platform.systems.content.delete' => false,
                        'platform.systems.content.update' => false,
                        'platform.systems.external.roles' => false,
                        'platform.systems.warning.active' => false,
                        'platform.systems.warning.create' => false,
                        'platform.systems.warning.delete' => false,
                        'platform.systems.warning.update' => false,
                        'platform.systems.monitoring.list' => false
                    ]
                )
            ],
        ]);
    }
};
