<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Console\Commands;

use Illuminate\Console\Command;
use Orchid\Platform\Models\Role;
use Orchid\Platform\Models\User;
use Orchid\Support\Facades\Dashboard;

class MakeUserAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auth:make-user-admin {id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make user admin by assigning admin role';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $userId = $this->argument('id');
        $this->assignAdminRole((string)$userId);
    }

    protected function assignAdminRole(string $id): void
    {
        $user = Dashboard::modelClass(User::class)->findOrFail($id);

        $adminRole = Role::query()->firstOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'Администратор',
                'permissions' => Dashboard::getAllowAllPermission(),
            ]
        );

        $user->roles()->syncWithoutDetaching([$adminRole->id]);

        if (!empty($user->getAttribute('permissions'))) {
            $user->forceFill(['permissions' => []])->save();
        }

        $this->info("User '{$user->email}' has been assigned admin role (ID: {$adminRole->id}).");
    }
}
