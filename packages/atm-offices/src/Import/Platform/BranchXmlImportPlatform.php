<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Import\Platform;

use GuzzleHttp\Exception\GuzzleException;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\TextArea;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Atm\Office\Import\Handlers\Branch\BranchXmlImportHandler;
use Tech\Atm\Office\Model\Import;
use Tech\Atm\Office\Services\AttributeValueService;
use Tech\Atm\Office\Services\ImportService;

class BranchXmlImportPlatform implements ImportPlatform
{
    public function __construct(
        protected AttributeValueService $attributeValueService,
        protected ImportService         $importService,
        protected Toast                 $toast,
        protected Import                $import,
    ) {
    }

    public function commandBar(): array
    {
        return [
            Button::make('Сохранить')
                ->method('save')
                ->icon('bs.save'),

            Button::make('Запустить')
                ->confirm('Перед запуском убедитесь что вы сохранили изменения!')
                ->type(Color::WARNING)
                ->method('run', [
                    'parameters' => []
                ]),
        ];
    }

    public function layout(): array
    {
        return [
            Layout::tabs([
                "Api ссылка" => Layout::rows([
                    Input::make('import.request.link')
                        ->title('Api ссылка')
                        ->required(),
                ]),
                "Правила маппинга полей" => Layout::rows([
                    Matrix::make('import.mapping.fields')
                        ->title('Правила маппинга полей')
                        ->columns([
                            'Xml path' => 'path',
                            'Значение атрибута' => 'attribute_values'
                        ])
                        ->fields([
                            'attribute_values' => Select::make()
                                ->options($this->attributeValueService->getForSelectField())
                                ->multiple(),
                        ]),
                ]),
                "Правила маппинга временных отрезков для фильтра" => Layout::rows([
                    Matrix::make('import.mapping.segment_times')
                        ->title('Правила маппинга временных отрезков для фильтра')
                        ->columns([
                            'Xml path' => 'path',
                            'Значение сегмента' => 'segment_times'
                        ])
                        ->fields([
                            'path' => TextArea::make()->style('height: 200px!important;'),
                            'segment_times' => Select::make()
                                ->class('q') // костыль для корректного отображения селекта
                                ->options($this->attributeValueService->getSegmentsTimeForSelectField())
                                ->multiple(),
                        ])
                ]),
            ]),
        ];
    }

    public function save(...$args)
    {
        [$request] = $args;

        $importRequest = $request->collect('import');

        if ($this->importService->saveHandler(
            $this->import,
            $importRequest->get('mapping', []),
            $importRequest->get('request', [])
        )) {
            $this->toast::success('Запись сохранена!');
            return null;
        }

        $this->toast::error('Запись не сохранена!');
    }

    public function name(): string
    {
        return 'XML Import '.$this->import->getAttribute('name');
    }

    /**
     * @throws GuzzleException
     */
    public function run(...$args): void
    {
        BranchXmlImportHandler::runImport($this->import);
        $this->toast::success('Импорт запущен!');
    }

    public static function makeInstanceFactory(Import $import): self
    {
        return new self(
            app(AttributeValueService::class),
            app(ImportService::class),
            app(Toast::class),
            $import
        );
    }
}
