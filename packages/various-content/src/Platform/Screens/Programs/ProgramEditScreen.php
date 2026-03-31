<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Programs;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Quill;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Auth\Platform\Services\PermissionService;
use Tech\History\Services\Events\EventHistoryService;
use Tech\History\Services\Events\UpdateEvent;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\Various\Content\Models\News\NewsTranslation;
use Tech\Various\Content\Models\Programs\Program;
use Tech\Various\Content\Models\Programs\ProgramCategories;
use Tech\Various\Content\Repositories\Programs\ProgramRepository;

final class ProgramEditScreen extends Screen
{
    public ?Program $item = null;

    public function __construct(
        protected ProgramRepository $repository,
        private PermissionService   $permissionService,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function query(?Program $program = null): iterable
    {
        return [
            'item' => $program ? $this->repository->findForPlatformEdit($program) : null,
        ];
    }

    public function name(): string
    {
        return $this->item?->exists ? 'Редактирование' : 'Создание';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::tabs([
                'Основное' => new class () extends Rows {
                    protected function fields(): iterable
                    {
                        $category = ProgramCategories::query()
                            ->with('translation')
                            ->whereRelation('translation', 'locale', app()->getLocale())
                            ->where('active', true)
                            ->get()
                            ->pluck('translation.title', 'id');

                        return [
                            Input::make('item.translation.locale')
                                ->title(__('Locale'))
                                ->value(app()->getLocale())
                                ->readonly(),
                            Input::make('item.translation.title')
                                ->type('text')
                                ->max(255)
                                ->required()
                                ->title(__('Заголовок')),
                            Input::make('item.translation.admin_title')
                                ->type('text')
                                ->max(255)
                                ->title(__('Заголовок в админ панели')),
                            Select::make('item.program_category_id')
                                ->title(__('Категория'))
                                ->empty('Без категории')
                                ->options($category),
                            Input::make('item.sort')
                                ->type('number')
                                ->title(__('Сортировка'))
                                ->value(500),

                            Switcher::make('item.active')
                                ->sendTrueOrFalse()
                                ->title(__('Активность'))
                                ->value(true)
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),

                            TextArea::make('item.translation.short_description')
                                ->rows(4)
                                ->title(__('Краткое описание')),

                            Quill::make('item.translation.description')
                                ->title(__('Описание')),

                            Matrix::make('item.translation.content')
                                ->title('Основной контент')
                                ->columns([
                                    'Текст' => 'text',
                                    'Тип' => 'type',
                                    'Линия снизу' => 'divider',
                                    'Доп. css класс' => 'class',
                                ])->fields([
                                    'text' => TextArea::make()->style('min-height: 200px'),
                                    'type' => Select::make()->options([
                                        'text' => 'текст',
                                        'subtitle' => 'подзаголовок',
                                        'tags' => 'теги',
                                        'list_item' => 'элемент списка',
                                        'text_list_item' => 'элемент списка (без буллитов)'
                                    ]),
                                    'divider' => CheckBox::make()->sendTrueOrFalse(),
                                    'class' => Input::make()
                                ])->help('Если выбраны теги - перечислите их через запятую'),

                            Group::make([
                                Matrix::make('item.translation.buttons')
                                    ->title('Кнопки')
                                    ->columns([
                                        'Название' => 'name',
                                        'Ссылка' => 'url',
                                        'Открыть в новой вкладке' => 'target_blank'
                                    ])
                                    ->maxRows(1)
                                    ->fields([
                                        'name' => Input::make(),
                                        'url' => Input::make(),
                                        'target_blank' => CheckBox::make()
                                            ->sendTrueOrFalse()->value(false)
                                    ]),
                                Select::make('item.translation.settings.buttons_place')
                                    ->title('Место расположения кнопок')
                                    ->options([
                                        'bottom' => 'Прижаты к низу блока',
                                        'after_content' => 'Сразу после контента',
                                    ]),
                                Input::make('item.translation.settings.buttons_class')
                                    ->title('Доп. css класс кнопки')
                                    ->help('Стили для кнопки')
                            ]),


                            Upload::make('item.translation.attachments')
                                ->groups(NewsTranslation::pictureGroup(BreakpointEnum::XXL))
                                ->title(NewsTranslation::picturesTitleByBreakpoint(BreakpointEnum::XXL))
                                ->maxFiles(1),

                            Upload::make('item.translation.attachments')
                                ->groups(NewsTranslation::pictureGroup(BreakpointEnum::LG))
                                ->title(NewsTranslation::picturesTitleByBreakpoint(BreakpointEnum::LG))
                                ->maxFiles(1),

                            Upload::make('item.translation.attachments')
                                ->groups(NewsTranslation::pictureGroup(BreakpointEnum::XS))
                                ->title(NewsTranslation::picturesTitleByBreakpoint(BreakpointEnum::XS))
                                ->maxFiles(1),


                            Button::make(__('Save'))
                                ->type(Color::BASIC)
                                ->icon('bs.check-circle')
                                ->method('save')
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value))
                        ];
                    }
                }
            ])
        ];
    }

    public function save(Program $program, Request $request): ?RedirectResponse
    {
        $this->permissionService->saveContentPermissionCheck($program, $request);

        $item = $program;
        $itemData = $request->collect('item')->except(['translation'])->toArray();
        $translationData = $request->collect('item.translation')->toArray();

        if (!array_key_exists('buttons', $translationData)) {
            $translationData['buttons'] = null;
        } else {
            $translationData['buttons'] = array_filter($translationData['buttons'] ?? [], static fn ($button) => !empty(mb_trim($button['name'] ?? '')) && !empty(mb_trim($button['url'] ?? '')));

            if (empty($translationData['buttons'])) {
                $translationData['buttons'] = null;
            } else {
                foreach ($translationData['buttons'] as &$button) {
                    $button['target_blank'] = (bool)($button['target_blank'] ?? false);
                }
            }
        }

        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->repository,
                $item->id,
                $request->user()->id
            ),
            function () use ($item, $itemData, $translationData) {
                $item = $this->repository->saveFromPlatform($item, $itemData, $translationData);
                if ($item->wasRecentlyCreated) {
                    return redirect()->route('platform.systems.program.edit', [
                        'program' => $item->id
                    ]);
                }

                Toast::info(__('Данные успешно сохранены'));

                return null;
            }
        );
    }
}
