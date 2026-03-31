<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Import;

use Tech\Atm\Office\Import\Handlers\Atm\AtmXmlImportHandler;
use Tech\Atm\Office\Import\Handlers\Branch\BranchXmlImportHandler;
use Tech\Atm\Office\Import\Handlers\ImportHandler;
use Tech\Atm\Office\Import\Platform\AtmXmlImportPlatform;
use Tech\Atm\Office\Import\Platform\BranchXmlImportPlatform;
use Tech\Atm\Office\Model\Import;

class ImportHandlerResolver
{
    public function __construct(
        protected Import $import
    ) {
    }

    public function resolve(int $type): ImportHandler
    {
        return match ($type) {
            AtmXmlImportHandler::type() => AtmXmlImportHandler::makeInstanceFactory($this->import)
                ->setImportPlatform(AtmXmlImportPlatform::makeInstanceFactory($this->import)),
            BranchXmlImportHandler::type() => BranchXmlImportHandler::makeInstanceFactory($this->import)
                ->setImportPlatform(BranchXmlImportPlatform::makeInstanceFactory($this->import))
        };
    }
}
