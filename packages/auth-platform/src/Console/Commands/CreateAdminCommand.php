<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Orchid\Platform\Models\Role;
use Orchid\Platform\Models\User;
use Orchid\Support\Facades\Dashboard;

class CreateAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auth:create-admin
                            {--name= : Имя администратора}
                            {--email= : Email администратора}
                            {--password= : Пароль администратора (если не указан, будет сгенерирован)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create admin user with admin role (instead of direct permissions)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = $this->option('name') ?? $this->ask('Введите имя администратора', 'Admin');
        $email = $this->option('email') ?? $this->ask('Введите email администратора', 'admin@admin.com');
        $password = $this->option('password') ?? $this->secret('Введите пароль (оставьте пустым для автогенерации)');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Некорректный email адрес.');
            return self::FAILURE;
        }

        if (User::query()->where('email', $email)->exists()) {
            $this->error("Пользователь с email {$email} уже существует.");
            return self::FAILURE;
        }

        if (empty($password)) {
            $password = Str::password(12);
            $this->info("Сгенерирован пароль: {$password}");
        }

        $adminRole = Role::query()->firstOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'Администратор',
                'permissions' => Dashboard::getAllowAllPermission(),
            ]
        );

        $user = User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'email_verified_at' => now(),
            'permissions' => [],
        ]);

        $user->roles()->attach($adminRole->id);

        $this->info("Администратор успешно создан!");
        $this->table(
            ['Поле', 'Значение'],
            [
                ['ID', $user->id],
                ['Имя', $user->name],
                ['Email', $user->email],
                ['Роль', $adminRole->name.' (slug: '.$adminRole->slug.')'],
            ]
        );

        return self::SUCCESS;
    }
}
