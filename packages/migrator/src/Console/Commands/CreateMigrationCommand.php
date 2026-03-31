<?php

declare(strict_types=1);

namespace Tech\Migrator\Console\Commands;

use Illuminate\Console\Command;
use Tech\Migrator\Services\CreatorMigration;
use Tech\Migrator\Services\RegisterMigration;

final class CreateMigrationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrator:create-migration
        {--name= : The name register migration}
        {--slug= : The slug register migration}
        {--params= : The ids model}
        {--createOrUpdate= : create or createOrUpdate values}
    ';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     *
     * php artisan migrator:create-migration --name=new_mg  --slug=page-builder --params=dc950d4b-a485-4f00-a3b7-a7bb11b3660c
     */
    public function handle(): void
    {
        $name = $this->input->getOption('name') ?? $this->ask('Name');

        $migrationClassesBySlug = app(RegisterMigration::class)->get();
        $slug = $this->input->getOption('slug') ?? $this->choice(
            'Slug',
            $migrationClassesBySlug,
            default: 'page-section',
        );
        $params = $this->input->getOption('params') ?? $this->ask('Params (delimiter ,)');
        $createOrUpdate = $this->input->getOption('createOrUpdate') ? 'create' : 'createOrUpdate';

        if ($name === null || $slug === null) {
            $this->error('Name or slug is empty');
            return;
        }

        $pathMigration = $this->getPathMigration();

        $creator = new CreatorMigration(
            app('files'),
            $this->getPathMigration()
        );

        $path = $creator->create($name, $slug, $pathMigration, [
            'params' => $params !== null ? explode(',', $params) : [],
            'createOrUpdate' => $createOrUpdate,
        ]);

        $this->info(sprintf('Created migration "%s"', $path));
        $this->info(sprintf('Params migration "%s"', $params));
    }

    protected function getPathMigration(): string
    {
        return __DIR__.'/../../../database/migrations';
    }
}
