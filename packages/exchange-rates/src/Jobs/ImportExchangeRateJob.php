<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Log;
use Tech\Exchange\Rates\Services\CurrencyRateImportService;
use Throwable;

final class ImportExchangeRateJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        protected string $importFrom
    ) {
    }

    /**
     * Execute the job.
     *
     * @throws ConnectionException
     */
    public function handle(): void
    {
        $importService = app(CurrencyRateImportService::class);

        match ($this->importFrom) {
            'mcsp' => $importService->importFromMcsp(),
            'site' => $importService->importFromSite(),
        };
    }

    public function failed(Throwable $exception): void
    {
        Log::error('ImportExchangeRateJob is failed', [
            'importFrom' => $this->importFrom,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTrace(),
        ]);

        if ($this->attempts() < 3) {
            self::dispatch($this->importFrom)->delay(now()->addHour());

            Log::info('ImportExchangeRateJob will retry after 1 minute', [
                'importFrom' => $this->importFrom,
            ]);
        }
    }
}
