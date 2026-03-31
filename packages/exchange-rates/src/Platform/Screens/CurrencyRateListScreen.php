<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Platform\Screens;

use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\Boolean;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Fields\Attach;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Layouts\Modal;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Color;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Exchange\Rates\Jobs\ImportExchangeRateJob;
use Tech\Exchange\Rates\Model\CurrencyRate;
use Tech\Exchange\Rates\Repositories\CurrencyRateRepository;
use Tech\Exchange\Rates\Services\Csv\CsvFileParser;
use Exception;
use Tech\Exchange\Rates\Services\CurrencyRateService;
use Tech\Exchange\Rates\Services\Xlsx\XlsxFileParser;
use Tech\History\Services\Events\DeleteEvent;
use Tech\History\Services\Events\EventHistoryService;
use Throwable;

class CurrencyRateListScreen extends Screen
{
    public function __construct(
        protected CsvFileParser          $csvFileParser,
        protected XlsxFileParser         $xlsxFileParser,
        protected CurrencyRateRepository $repository,
    ) {
    }

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [
            'items' => $this->repository->platformPaginate()
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): ?string
    {
        return 'Валюты';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Button::make(__('Импорт API'))
                ->type(Color::PRIMARY)
                ->method('refreshRates')
                ->icon('download')
                ->method('refreshRates')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CURRENCY_ACTION->value)),

            //todo: запасной функционал, на данный момент не используется
            //            ModalToggle::make(__('Импорт CSV'))
            //                ->modalTitle(__('Импорт CSV-файла'))
            //                ->type(Color::INFO)
            //                ->modal('uploadCsvModal')
            //                ->method('uploadCsvFile')
            //                ->icon('file-text')
            //                ->canSee(Auth::user()?->hasAccess(PermissionType::CURRENCY_ACTION->value)),

            ModalToggle::make(__('Импорт XLSX'))
                ->modalTitle(__('Импорт XLSX-файла'))
                ->type(Color::SUCCESS)
                ->modal('uploadXlsxModal')
                ->method('uploadXlsxFile')
                ->icon('file-excel')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CURRENCY_ACTION->value)),
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::modal('uploadCsvModal', Layout::rows([
                Attach::make('item.file')
                    ->help('Формат CSV. Разделитель колонок — ;')
                    ->title('CSV файл')
                    ->maxSize(1024)
                    ->accept('text/csv')
                    ->required(),

                Group::make([
                    DateTimer::make('item.date_range.start')
                        ->title('Начало действия')
                        ->enableTime()
                        ->format24hr()
                        ->value(now()->format('Y-m-d H:i'))
                        ->required(),
                    DateTimer::make('item.date_range.end')
                        ->title('Конец действия')
                        ->enableTime()
                        ->format24hr()
                        ->value(now()->addDay()->format('Y-m-d H:i'))
                        ->required()
                ]),
            ]))
                ->size(Modal::SIZE_LG)
                ->applyButton('Загрузить CSV'),

            Layout::modal('uploadXlsxModal', Layout::rows([
                Attach::make('item.file')
                    ->help('Формат XLSX или XLS')
                    ->title('XLSX файл')
                    ->maxSize(2048)
                    ->accept('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel')
                    ->required(),
            ]))
                ->size(Modal::SIZE_LG)
                ->applyButton('Загрузить XLSX'),

            Layout::table('items', [
                TD::make(__('Actions'))
                    ->align(TD::ALIGN_CENTER)
                    ->width('100px')
                    ->render(static fn (CurrencyRate $item) => DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([

                            Button::make(__('Delete'))
                                ->icon('bs.trash3')
                                ->confirm(__('Вы уверены что хотите удалить?'))
                                ->method('remove', [
                                    'id' => $item->getKey(),
                                ]),

                            Button::make($item->active ? __('Скрыть') : __('Активировать'))
                                ->icon($item->active ? 'bs.eye-slash' : 'bs.eye')
                                ->method('toggleActive', [
                                    'id' => $item->getAttribute('external_id'),
                                ]),
                        ]))->canSee(Auth::user()?->hasAccess(PermissionType::CURRENCY_ACTION->value)),
                TD::make('external_id', 'External ID'),
                TD::make('currency_debit', 'Debit')->sort(),
                TD::make('currency_credit', 'Credit')->sort(),
                TD::make('rate_type', 'Type')->sort(),
                TD::make('unit', 'Unit'),
                TD::make('buy_rate', 'Buy'),
                TD::make('sell_rate', 'Sell'),

                TD::make('active', __('Активность'))
                    ->sort()
                    ->alignRight()
                    ->usingComponent(Boolean::class, true: 'Активен', false: 'Скрыт')
                    ->cantHide(),

                TD::make('date_from', __('Действуют с'))
                    ->usingComponent(DateTimeSplit::class)
                    ->align(TD::ALIGN_RIGHT),

                TD::make('date_to', __('Конец действия'))
                    ->usingComponent(DateTimeSplit::class)
                    ->align(TD::ALIGN_RIGHT)
                    ->defaultHidden(),

                TD::make('created_at', __('Created'))
                    ->usingComponent(DateTimeSplit::class)
                    ->align(TD::ALIGN_RIGHT),

                TD::make('updated_at', __('Last edit'))
                    ->usingComponent(DateTimeSplit::class)
                    ->align(TD::ALIGN_RIGHT),
            ]),
        ];
    }

    /**
     * Переключение статуса активности валютной пары
     */
    public function toggleActive(string $id): void
    {
        try {
            $currencyRate = $this->repository->getByExternalId($id);

            if (!$currencyRate) {
                Toast::error('Валютная пара не найдена');
                return;
            }

            $currencyRate->active = !$currencyRate->active;
            $currencyRate->save();

            app(CurrencyRateService::class)->resetCache();

            $statusCurrencyText = $currencyRate->currency_credit.'/'.$currencyRate->currency_debit;
            $status = $currencyRate->active ? $statusCurrencyText.' активна' : $statusCurrencyText.' скрыта';

            Toast::info("Валютная пара {$status}");
        } catch (Throwable $e) {
            Log::error('Toggle active failed: '.$e->getMessage(), [
                'exception' => $e
            ]);

            Toast::error('Ошибка при изменении статуса');
        }
    }

    /**
     * Загрузка CSV-файла
     *
     * @throws Exception
     */
    public function uploadCsvFile(Request $request): void
    {
        if (!$request->user()->hasAccess(PermissionType::CURRENCY_ACTION->value)) {
            Alert::error('У вас нет прав для выполнения этого действия');
        }

        $fileId = $request->input('item.file');
        $dateRange = $request->input('item.date_range');

        if ($this->csvFileParser->parseAndSaveByFileId((int)$fileId, Carbon::parse($dateRange['start']), Carbon::parse($dateRange['end']))) {
            Toast::info('CSV файл успешно загружен');
            return;
        }

        Toast::error('Ошибка при загрузке CSV файла!');
    }

    /**
     * Загрузка XLSX-файла
     *
     * @throws Exception
     */
    public function uploadXlsxFile(Request $request): void
    {
        if (!$request->user()->hasAccess(PermissionType::CURRENCY_ACTION->value)) {
            Alert::error('У вас нет прав для выполнения этого действия');
        }

        $fileId = $request->input('item.file');

        if ($this->xlsxFileParser->parseAndSaveByFileId((int)$fileId)) {
            Toast::info('XLSX файл успешно загружен');
            return;
        }

        Toast::error('Ошибка при загрузке XLSX файла!');
    }

    public function refreshRates(): void
    {
        try {
            ImportExchangeRateJob::dispatch('mcsp');

            Toast::info('Запущено обновление курсов валют');
        } catch (Throwable $e) {
            Log::error('ImportExchangeRateJob failed: '.$e->getMessage(), [
                'exception' => $e
            ]);

            Toast::error('Не удалось запустить обновление курсов валют');
        }
    }

    public function remove(string $id, Request $request): ?RedirectResponse
    {
        return app(EventHistoryService::class)->send(
            new DeleteEvent($this->repository, $id, $request->user()->id),
            function (callable $cancel) use ($id) {
                $res = $this->repository->delete($id);
                if ($res) {
                    Toast::info('Удаление успешно');
                    return null;
                }

                Toast::error('Что-то пошло не так');
                $cancel();
                return null;
            }
        );
    }
}
