<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Platform\Screens\Import;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Orchid\Alert\Toast;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;
use Tech\Atm\Office\Import\Handlers\Atm\AtmXmlImportHandler;
use Tech\Atm\Office\Import\Handlers\Branch\BranchXmlImportHandler;
use Tech\Atm\Office\Model\Import;
use Tech\Atm\Office\Services\ImportService;
use Tech\Auth\Platform\Enums\PermissionType;

class ImportListScreen extends Screen
{
    public function __construct(
        protected ImportService $service,
        protected Toast         $toast
    ) {
    }

    public function query(): iterable
    {
        return [
            'imports' => $this->service->platformPagination()
        ];
    }

    public function name(): ?string
    {
        return 'Импорты';
    }

    protected function commandBar(): iterable
    {
        return [
            ModalToggle::make(__('Добавить обработчик'))
                ->modal('createImport')
                ->method('createImport')
                ->canSee(Auth::user()?->hasAccess(PermissionType::ATM_CREATE->value)),
        ];
    }

    public function layout(): iterable
    {
        $editTitle = Auth::user()?->hasAccess(PermissionType::ATM_UPDATE->value) ? __('Edit') : 'Просмотр';
        $editIcon = Auth::user()?->hasAccess(PermissionType::ATM_UPDATE->value) ? 'bs.pencil' : 'bs.eye';

        return [
            Layout::modal(
                'createImport',
                Layout::rows([
                    Input::make('import.name')
                        ->title(__('Название импорта'))
                        ->required(),
                    Select::make('import.type')->options([
                        AtmXmlImportHandler::type() => AtmXmlImportHandler::class,
                        BranchXmlImportHandler::type() => BranchXmlImportHandler::class,
                    ])->required(),
                ]),
            )
                ->applyButton('Сохранить')
                ->withoutApplyButton(!Auth::user()?->hasAnyAccess([PermissionType::ATM_CREATE->value,PermissionType::ATM_UPDATE->value])),

            Layout::table('imports', [
                TD::make(__('Actions'))
                    ->align(TD::ALIGN_CENTER)
                    ->width('100px')
                    ->render(static fn (Import $model) => DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([
                            Link::make(__('Edit'))
                                ->name($editTitle)
                                ->route('platform.systems.import.edit', $model->getKey())
                                ->icon($editIcon),

                            Button::make(__('Delete'))
                                ->icon('bs.trash3')
                                ->confirm(__('Вы уверены что хотите удалить?'))
                                ->method('remove', [
                                    'value' => $model->getKey(),
                                ])
                                ->canSee(Auth::user()?->hasAccess(PermissionType::ATM_DELETE->value)),
                        ])),

                TD::make('name', __('Название')),

                TD::make('created_at', 'Updated')
                    ->width('100')
                    ->usingComponent(DateTimeSplit::class)
                    ->align(TD::ALIGN_RIGHT),

                TD::make('created_at', 'Created')
                    ->width('100')
                    ->usingComponent(DateTimeSplit::class)
                    ->align(TD::ALIGN_RIGHT),
            ]),
        ];
    }

    public function createImport(Request $request): ?RedirectResponse
    {
        $importValue = $request->collect('import');

        if ($import = $this->service->createHandler((string)$importValue->get('name'), (int)$importValue->get('type'))) {
            $this->toast->success('Запись создана!');
            return redirect()->route('platform.systems.import.edit', $import->getKey());
        }
        $this->toast->error('Запись создана!');
        return null;
    }
}
