<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Platform\Screens\Import;

use Illuminate\Http\Request;
use Orchid\Screen\Screen;
use Tech\Atm\Office\Import\Handlers\ImportHandler;
use Tech\Atm\Office\Import\ImportHandlerResolver;
use Tech\Atm\Office\Model\Import;

class ImportEditScreen extends Screen
{
    public ?ImportHandler $handler = null;

    public function query(Import $import): iterable
    {
        return [
            'handler' => new ImportHandlerResolver($import)->resolve($import->getAttribute('type')),
            'import' => $import,
        ];
    }

    public function name(): string
    {
        return $this->handler->importPlatform()->name();
    }

    public function commandBar(): iterable
    {
        return $this->handler->importPlatform()->commandBar();
    }

    public function layout(): iterable
    {
        return $this->handler->importPlatform()->layout();
    }

    public function save(Request $request): mixed
    {
        return $this->handler->importPlatform()->save(...func_get_args());
    }

    public function run(Request $request)
    {
        return $this->handler->importPlatform()->run(...func_get_args());
    }
}
