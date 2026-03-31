<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Orchid\Platform\Models\Role;
use Orchid\Support\Facades\Dashboard;
use Tech\Auth\Platform\Models\User;

return new class () extends Migration {
    public function up(): void
    {
        $roleAdmin = Role::updateOrCreate(
            [
                'slug' => 'admin'
            ],
            [
                'name' => 'Администратор',
                'permissions' => Dashboard::getAllowAllPermission()
            ]
        );

        $roleAdmin->save();

        $adminUser = User::query()->where('email', 'admin@admin.com')->first();

        if ($adminUser) {
            $adminUser->roles()->syncWithoutDetaching($roleAdmin->id);
        }
    }

    public function down(): void
    {
    }
};
