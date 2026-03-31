<?php

declare(strict_types=1);

namespace Tech\Migrator\Console\Commands;

use Illuminate\Console\Command;
use Tech\Migrator\Services\CreatorMigrationFromDatabase;

class CreateMigrationsFromDatabase extends Command
{
    protected $signature = 'migrator:create-from-db
        {--name=edit-content : Базовое имя миграции}
        {--user= : ID пользователя для фильтрации}
        {--createOrUpdate=create : Режим создания}
        {--system : Системные миграции (user_id = null)}
        {--force : Создать миграции даже для обработанных записей}
    ';

    protected $description = 'Создает миграции на основе изменений из БД';

    public function handle(CreatorMigrationFromDatabase $service): int
    {
        $result = $service->createMigrations(
            $this->option('name'),
            (int)$this->option('user'),
            $this->option('createOrUpdate'),
            $this->option('system'),
            $this->option('force')
        );

        if ($result['success']) {
            $this->info($result['message']);
            return self::SUCCESS;
        }

        $this->error($result['message']);
        return self::FAILURE;
    }
}
