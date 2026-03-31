<?php

declare(strict_types=1);

namespace Tech\Migrator\Console\Commands;

use Illuminate\Console\Command;
use Tech\Exchange\Rates\Jobs\ImportExchangeRateJob;

class ImportExchangeRatesCommand extends Command
{
    /**
     * Название и сигнатура команды
     *
     * @var string
     */
    protected $signature = 'exchange:import
                            {source : Источник для импорта (mcsp или site)}
                            {--queue : Запустить через очередь}';

    /**
     * Описание команды
     *
     * @var string
     */
    protected $description = 'Импорт курсов валют из указанного источника';

    /**
     * Выполнение команды
     */
    public function handle()
    {
        $source = $this->argument('source');
        $useQueue = $this->option('queue');

        if (!in_array($source, ['mcsp', 'site'])) {
            $this->error('Неверный источник. Допустимые значения: mcsp, site');
            return 1;
        }

        if ($useQueue) {
            ImportExchangeRateJob::dispatch($source);
            $this->info("Задача импорта из {$source} добавлена в очередь");
        } else {
            dispatch_sync(new ImportExchangeRateJob($source));
            $this->info("Импорт из {$source} выполнен синхронно");
        }

        return 0;
    }
}
