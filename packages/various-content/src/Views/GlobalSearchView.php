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

final class GlobalSearchView extends AbstractView
{
    public function __construct(
        private readonly IconService              $iconService,
        protected readonly SiteDictionaryService  $dictionaryService,
    ) {
    }

    public static function name(): string
    {
        return 'Глобальный поиск';
    }

    public static function slug(): string
    {
        return 'global-search';
    }

    public function view(Request $request): void
    {
        $this->iconService->attachUsedIcons(config('search.icons'));
        $dictionary = $this->dictionaryService->getMapByCodes(config('search.dictionary_keys'));
        $tod = $this->pageSectionBuilder->translation_or_default;
        $this->data = [
            'settings' => $tod?->settings,
            'placeholder' => $tod?->data['placeholder'] ?? null,
            'dictionary' => $dictionary,
        ];

        $this->template = 'various-content::components.global-search.base';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [
            'Поиск' => new class () extends Rows {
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
