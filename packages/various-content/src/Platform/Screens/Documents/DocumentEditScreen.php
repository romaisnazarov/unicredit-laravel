<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Documents;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Switcher;
use Tech\Various\Content\Platform\Fields\DocumentUpload;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Auth\Platform\Services\PermissionService;
use Tech\History\Services\Events\EventHistoryService;
use Tech\History\Services\Events\UpdateEvent;
use Tech\MainKernel\Enums\Language;
use Tech\MainKernel\Jobs\Search\SearchDeleteJob;
use Tech\Page\Builder\Services\PublishScheduleService;
use Tech\Various\Content\Enums\AttachmentType;
use Tech\Various\Content\Models\Documents\Document;
use Tech\Various\Content\Repositories\Documents\DocumentRepository;

final class DocumentEditScreen extends Screen
{
    public ?Document $item = null;

    public function __construct(
        protected DocumentRepository   $repository,
        private PermissionService      $permissionService,
        private PublishScheduleService $publishScheduleService,
    ) {
    }

    public function query(Document $document): iterable
    {
        $document->load([
            'translations' => static fn ($query) => $query->with(['attachments']),
            'tod'
        ]);
        $document->translations_group = $document->translations->keyBy('locale');

        return [
            'item' => $document,
            'admin_title' => $document->tod?->admin_title
        ];
    }

    public function name(): string
    {
        return $this->item?->exists ? 'Редактирование' : 'Создание';
    }

    /**
     * @inheritDoc
     */
    public function layout(): iterable
    {
        return [
            Layout::tabs(array_filter([
                'Основное' => Layout::rows([
                    Switcher::make('item.active')
                        ->title('Активность')
                        ->sendTrueOrFalse()
                        ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_ACTIVE->value)),
                    Switcher::make('item.hide_from_search')
                        ->sendTrueOrFalse()
                        ->title(__('Скрыть из глобального поиска')),
                    Input::make('admin_title')
                        ->title(__('Название файла в админ панели')),

                    ...array_map(fn (Language $lang) => Group::make([
                        Input::make('item.translations_group.'.$lang->value.'.title')
                            ->title(__(sprintf('Название файла [%s]', $lang->value))),
                        DocumentUpload::make('item.translations_group.'.$lang->value.'.attachments')
                            ->title(__(sprintf('Файл [%s]', $lang->value)))
                            ->groups(AttachmentType::DOCUMENT->value)
                            ->maxFiles(1)
                            ->help(
                                'Ссылка на файл: /documents/'.optional(
                                    collect($this->item->translations_group[$lang->value]['attachments'] ?? [])->first()
                                )['original_name'] ?? null
                            ),
                    ]), Language::cases()),

                    Button::make(__('Save'))
                        ->type(Color::BASIC)
                        ->icon('bs.check-circle')
                        ->method('save')
                        ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value))
                ]),
                'Публикация документа' => $this->item->exists ? Layout::rows([
                    Switcher::make('item.publishSchedule.active')
                        ->sendTrueOrFalse()
                        ->title('Активировать отложенную публикацию')
                        ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_ACTIVE->value)),
                    DateTimer::make('item.publishSchedule.start_date')
                        ->title('Дата публикации')
                        ->format24hr()
                        ->enableTime()
                        ->placeholder('Укажите дату публикации')
                        ->help('Устанавливать время кратное 5 минутам')
                        ->required()
                        ->min(Carbon::now())
                        ->format('Y-m-d H:i'),

                    Button::make(__('Save'))
                        ->type(Color::BASIC)
                        ->icon('bs.check-circle')
                        ->method('savePublishSchedule')
                        ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value))
                ]) : null
            ]))
        ];
    }

    public function save(Request $request, Document $document): ?RedirectResponse
    {
        $this->permissionService->saveContentPermissionCheck($document, $request);

        $itemData = $request->collect('item')->except(['translations', 'translations_group', 'publishSchedule'])->toArray();
        $adminTitle = $request->get('admin_title');
        $translationsMapData = $request->collect('item.translations_group')
            ->map(static function ($item) use ($adminTitle) {
                $item['admin_title'] = $adminTitle;
                return $item;
            })
            ->toArray();

        if ($itemData['hide_from_search']) {
            $document->skipSearchIndex = true;
            SearchDeleteJob::dispatch($document);
        }

        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->repository,
                $document->getKey(),
                $request->user()->id
            ),
            function () use ($document, $itemData, $translationsMapData) {
                $this->repository->saveFromPlatform($document, $itemData, $translationsMapData, []);
                if ($document->wasRecentlyCreated) {
                    return redirect()->route('platform.systems.document.edit', [
                        'document' => $document->getKey()
                    ]);
                }

                Toast::info(__('Данные успешно сохранены'));

                return null;
            }
        );
    }

    public function savePublishSchedule(Request $request, Document $document)
    {
        $this->permissionService->saveContentPermissionCheck($document, $request);

        $itemData = $request->collect('item')->except(['translations', 'translations_group', 'publishSchedule'])->toArray();
        $translationsMapData = $request->collect('item.translations_group')->toArray();
        $publishScheduleData = $request->collect('item.publishSchedule')->toArray();

        if ($publishScheduleData['start_date'] === null && (bool)$publishScheduleData['active'] === true) {
            Alert::error('Поле "Дата публикации" не должно быть пустым');

            return redirect()->route('platform.systems.document.edit', [
                'document' => $document->getKey()
            ]);
        }
        $publishScheduleData = $this->publishScheduleService->createPublishScheduleData($publishScheduleData, $document->id, Document::class);

        if (empty($publishScheduleData)) {
            return redirect()->route('platform.systems.document.edit', [
                'document' => $document->getKey()
            ]);
        }

        $this->repository->saveFromPlatform($document, $itemData, $translationsMapData, $publishScheduleData);

        Toast::info(__('Данные успешно сохранены'));

        return redirect()->route('platform.systems.document.edit', [
            'document' => $document->getKey()
        ]);
    }
}
