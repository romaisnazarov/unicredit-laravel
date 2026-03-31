<?php

declare(strict_types=1);

namespace Tech\Migrator\Console\Commands;

use Illuminate\Console\Command;
use Tech\Migrator\Services\RegisterMigration;

final class ShowCanMigrationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrator:show-can-migration {name=some_name} {category?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $items = app(RegisterMigration::class)->get($this->argument('category'));

        foreach ($items as $item) {
            $this->comment(sprintf('%s - %s command', $item, $item::slug()));
            $this->info(sprintf('php artisan migrator:create-migration --name=%s --slug=%s --params=', $this->argument('name'), $item::slug()));
            $this->line('');
        }
    }
}
