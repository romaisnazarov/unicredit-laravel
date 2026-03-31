<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Tech\Icons\Services\IconService;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Page\Builder\Services\SiteDictionaryService;

final class NewsListWithFilterView extends AbstractView
{
    protected const array DICTIONARY_KEYS = [
        'news_search', 'read', 'find'
    ];
    public function __construct(
        private readonly IconService              $iconService,
        protected readonly SiteDictionaryService  $dictionaryService,
    ) {
    }

    public static function name(): string
    {
        return 'Список новостей (с фильтрацией)';
    }

    public static function slug(): string
    {
        return 'news-list-with-filter';
    }

    public function view(Request $request): void
    {
        $dictionary = $this->dictionaryService->getMapByCodes(self::DICTIONARY_KEYS);
        $this->iconService->attachUsedIcons([
            'arrow-double-right',
            'arrow-right',
        ]);
        $tod = $this->pageSectionBuilder->translation_or_default;
        $this->data = [
            'settings' => $tod?->settings,
            'placeholder' => $tod?->data['placeholder'] ?? null,
            'dictionary' => $dictionary,
            'id' => $this->pageSectionBuilder->id,
        ];

        $this->template = 'various-content::components.news-list.with-filter';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [
            'Фильтр' => new class () extends Rows {
                protected function fields(): iterable
                {
                    return [
                        Input::make('section.translation.data.placeholder')
                            ->title('Плейсхолдер поисковой строки'),

                        Button::make(__('Save'))
                            ->type(Color::BASIC)
                            ->icon('bs.check-circle')
                            ->method('save')
                    ];
                }
            }
        ];
    }
}
