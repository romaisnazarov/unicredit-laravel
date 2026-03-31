<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Services;

use Tech\Atm\Office\Model\Import;
use Throwable;

class ImportMappingPathRegistry
{
    protected array $paths = [];

    public function __construct(
        protected readonly Import $import,
        protected readonly ImportService $service
    ) {
    }

    public function add(string $type, array $newPaths): void
    {
        if (!isset($this->paths[$type])) {
            $this->paths[$type] = [];
        }

        $this->paths[$type] = array_unique([
            ...$this->paths[$type],
            ...$newPaths,
        ]);
    }

    /**
     * @throws Throwable
     */
    public function commit(): void
    {
        foreach ($this->paths as $type => $paths) {
            if (!empty($paths)) {
                $this->service->addMappingKeys($this->import->getKey(), $paths, $type);
            }
        }
    }
}
