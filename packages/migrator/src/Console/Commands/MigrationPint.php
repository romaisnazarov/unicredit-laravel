<?php

declare(strict_types=1);

namespace Tech\Migrator\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

final class MigrationPint extends Command
{
    /** @var string */
    protected $signature = 'migrator:pint {--file= : The path to file for pint}';

    /** @var string */
    protected $description = 'Pint migration on creating';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $process = new Process(
            command: ['composer', 'pint', '-q',  $this->input->getOption('file')],
            env: ['COMPOSER_HOME' => '/var/www/.composer']
        );
        $process->setTimeout(null);

        try {
            $process->mustRun();
            $this->info($process->getOutput());
        } catch (ProcessFailedException $e) {
            $this->error($e->getMessage());
        }
    }
}
