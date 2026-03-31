<?php

declare(strict_types=1);

namespace Tech\Monitor\Services;

use Tech\Monitor\Enums\ProcessStatusEnum;
use Tech\Monitor\Repositories\ReportProcessRepository;

class ProcessService
{
    public function __construct(
        protected ReportProcessRepository $reportProcessRepository,
    ) {
    }

    public function reportSupervisorStatus(string $dc): bool
    {
        $raw = shell_exec('supervisorctl status');
        $lines = explode("\n", mb_trim($raw));
        $processes = [];

        foreach ($lines as $line) {
            if (preg_match('/^(\S+)\s+(\S+)\s+(.*)$/', $line, $matches)) {
                $processes[] = [
                    'name' => $matches[1],
                    'dc' => $dc,
                    'state' => ProcessStatusEnum::findSupervisorStatus($matches[2])->value,
                    'info' => $matches[3],
                    'error_info' => '',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        $this->reportProcessRepository->multiInsert($processes);
        $this->reportProcessRepository->deleteOnlyLast($dc);

        return true;
    }
}
