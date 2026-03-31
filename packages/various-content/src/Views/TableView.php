<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\Fields\Code;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Various\Content\Enums\TableTemplate;
use Tech\Various\Content\Platform\Layouts\SectionStyleLayout;
use Tech\Various\Content\Services\Platform\ModelSaver;
use Tech\Various\Content\Services\ShortCodes\ShortCodeService;
use Tech\Various\Content\Views\Dto\TableDto;

final class TableView extends AbstractView
{
    public function __construct(
        private readonly ModelSaver $modelSaver,
        private readonly ShortCodeService $shortCodeService,
    ) {
    }

    public static function name(): string
    {
        return 'Таблица';
    }

    public static function slug(): string
    {
        return 'table';
    }

    public function view(Request $request): void
    {
        $section = $this->pageSectionBuilder;
        $data = $section->translation_or_default?->data;

        $source = $data['html']['source'] ? $this->shortCodeService->replaceShortCodes($data['html']['source']) : null;

        $blocks = $data['html']['blocks'] ?? [];
        usort($blocks, static fn ($a, $b) => $a['sort'] <=> $b['sort']);
        foreach ($blocks as &$block) {
            foreach ($block as &$column) {
                $column = $column ? $this->shortCodeService->replaceShortCodes($column) : $column;
            }
        }

        $columns = isset($data['html']['columns']) ? collect($data['html']['columns'])
            ->pluck('highlight', 'title')
            ->all() : [];

        $this->setDto(new TableDto(
            title: $section->translation_or_default->title,
            items: $blocks,
            columns: $columns,
            showHeader: (bool) $data['html']['showTableHeaders'] ?? false,
            tableClass: $data['html']['tableClass'] ?? null,
            source: $source,
            settings: $section->translation_or_default?->settings,
            id: $section->id
        ));

        $this->template = isset($section->template) ? TableTemplate::tryFrom($section->template)?->template() : TableTemplate::MAIN->template();
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [
            'Таблица' => new class ($sectionBuilder) extends Rows {
                public function __construct(
                    private $sectionBuilder,
                ) {
                }

                protected function fields(): iterable
                {
                    $data = $this->sectionBuilder->translation_or_default?->data;

                    $columns = isset($data['html']) && isset($data['html']['columns'])
                        ? array_merge(array_column($data['html']['columns'], 'title'), ['Подсветить' => 'highlight', 'sort']) : [];

                    return [
                        Input::make('section.translation.data.html.tableClass')
                            ->title('Класс для таблицы'),
                        Matrix::make('section.translation.data.html.columns')
                            ->title('Добавьте колонки и нажмите "сохранить"')
                            ->columns(['Имя колонки' => 'key', 'Заголовок для отображения' => 'title','Подсветить' => 'highlight'])
                            ->fields([
                                'highlight' => CheckBox::make()->sendTrueOrFalse(),
                            ])
                            ->addRowLabel('Добавить колонку'),

                        Switcher::make('section.translation.data.html.showTableHeaders')
                            ->title('Отображать хедер таблицы?')
                            ->sendTrueOrFalse(),

                        Matrix::make('section.translation.data.html.blocks')
                            ->columns($columns)
                            ->fields([
                                'sort' => Input::make()->type('number'),
                                'highlight' => CheckBox::make()->sendTrueOrFalse(),
                            ]),
                        Button::make(__('Save'))
                            ->type(Color::BASIC)
                            ->icon('bs.check-circle')
                            ->method('save')
                    ];
                }
            },
            'Таблица (сырой HTML)' => new class () extends Rows {
                protected function fields(): iterable
                {
                    return [
                        Code::make('section.translation.data.html.source')
                            ->height('900px')
                            ->lineNumbers()
                            ->title('Сырая верстка')
                    ];
                }
            },
            'Шаблон' => new class () extends Rows {
                protected function fields(): iterable
                {
                    return [
                        Select::make('section.template')
                            ->title('Шаблон вывода')
                            ->fromEnum(TableTemplate::class, 'name'),
                    ];
                }
            },
            'Общая стилизация секции' => new SectionStyleLayout()

        ];
    }

    public function savePlatform(Request $request, PageSectionBuilder $sectionBuilder): bool
    {
        $sectionData = $request->collect('section');
        $dataForSave = $this->modelSaver->prepareData($sectionData, [], ['attachments']);
        $syncClosure = $this->modelSaver->makeSyncClosure();
        $this->modelSaver->saveFromPlatform($sectionBuilder, $dataForSave, $syncClosure);

        return true;
    }
}
