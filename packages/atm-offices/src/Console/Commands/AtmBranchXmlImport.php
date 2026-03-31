<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Console\Commands;

use Exception;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Console\Command;
use Log;
use Symfony\Component\Console\Command\Command as CommandAlias;
use Tech\Atm\Office\Enums\LocationType;
use Tech\Atm\Office\Import\Handlers\Atm\AtmXmlImportHandler;
use Tech\Atm\Office\Import\Handlers\Branch\BranchXmlImportHandler;
use Tech\Atm\Office\Model\Import;

class AtmBranchXmlImport extends Command
{
    protected $signature = 'offices:import {type : Тип импорта - atm или branch}';
    protected $description = 'Automatically import ATM or BRANCH data from API';

    /**
     * @throws GuzzleException
     */
    public function handle(): int
    {
        $typeInput = mb_strtolower($this->argument('type'));

        $locationType = match ($typeInput) {
            'branch' => LocationType::BRANCH,
            'atm' => LocationType::ATM,
            default => null
        };

        if (!$locationType) {
            $this->error('Invalid location type! Check type for import.');
            return CommandAlias::FAILURE;
        }

        $import = Import::where('type', $locationType->value)->first();

        if (!$import) {
            $this->error("Import configuration for {$import->name} not found!");
            return CommandAlias::FAILURE;
        }

        if (empty($import->request['link'])) {
            $this->error('API URL is not configured!');
            return CommandAlias::FAILURE;
        }

        if (empty($import->mapping['fields']) || empty($import->mapping['segment_times'])) {
            $this->error('Mapping rules are not configured. Please configure manually first.');
            return CommandAlias::FAILURE;
        }

        $this->info("Starting import: {$import->name}");

        try {
            match ($typeInput) {
                'branch' => BranchXmlImportHandler::runImport($import),
                'atm' => AtmXmlImportHandler::runImport($import),
            };

            $this->info('Import completed successfully');
            return CommandAlias::SUCCESS;
        } catch (Exception $e) {
            $this->error('Import failed: '.$e->getMessage());
            Log::error("Scheduled import failed for {$import->name}", [
                'import_id' => $import->id,
                'type' => $locationType->value,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return CommandAlias::FAILURE;
        }
    }
}
