<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Jobs;

use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Validation\ValidationException;
use Tech\Atm\Office\Import\Handlers\ImportHandler;
use Tech\Atm\Office\Model\Import;
use Tech\MainKernel\Queue\LoadFirstFreeWorker;
use Throwable;

class ProcessXmlPageJob implements ShouldQueue, LoadFirstFreeWorker
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $timeout = 300;

    /**
     * @param class-string<ImportHandler> $xmlImportHandlerClass
     */
    public function __construct(
        public Import $import,
        public string $xmlImportHandlerClass,
        public string $url,
        public int    $page,
    ) {
    }

    /**
     * @throws GuzzleException
     * @throws ValidationException
     * @throws Throwable
     */
    public function handle(): void
    {
        $this->xmlImportHandlerClass::runJob($this->import, $this->url, $this->page);
    }
}
