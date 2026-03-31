<?php

declare(strict_types=1);

namespace Tech\Monitor\Commands;

use Illuminate\Console\Command;
use Tech\Monitor\Services\ServerCommandService;
use Log;

class ServerCommandCommand extends Command
{
    protected $signature = 'monitor:execute-server-commands {--dc=}';

    protected $description = 'Выполняет команды из бд';

    public function handle(): void
    {
        $dc = $this->option('dc') ?? config('app.dc_name');

        $res = app(ServerCommandService::class)->executeByDc($dc);

        $resMess = sprintf('Команды исполнены, сервер "%s"', $dc);

        if ($res->isNotEmpty()) {
            Log::info($resMess, $res->toArray());
        }

        $this->info($resMess);
    }
}
