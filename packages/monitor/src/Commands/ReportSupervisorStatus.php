<?php

declare(strict_types=1);

namespace Tech\Monitor\Commands;

use Illuminate\Console\Command;
use Tech\Monitor\Services\ProcessService;

class ReportSupervisorStatus extends Command
{
    protected $signature = 'monitor:supervisor-report-status {--dc=}';

    protected $description = 'Сохраняет статус supervisor процессов';

    public function handle(): void
    {
        $dc = $this->option('dc') ?? config('app.dc_name');

        app(ProcessService::class)->reportSupervisorStatus($dc);

        $this->info('Supervisor статус сохранён');
    }
}
