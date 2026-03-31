<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;

final class SearchView extends AbstractView
{
    public static function name(): string
    {
        return 'Поиск';
    }

    public static function slug(): string
    {
        return 'search';
    }

    public function view(Request $request): void
    {
        $tod = $this->pageSectionBuilder->getAttribute('translation_or_default');
        $this->data = [
            'title' => $tod?->getAttribute('title'),
            'description' => $tod?->getAttribute('description'),
            ...$tod['data'] ?? []
        ];
        $this->template = 'various-content::components.search.base';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [
            'Настройки' => new class () extends Rows {
                protected function fields(): iterable
                {
                    return [
                        Group::make([
                            Matrix::make('section.translation.data.button')
                                ->title('Кнопка под описанием')
                                ->maxRows(1)
                                ->columns([
                                    'Название' => 'name',
                                    'Ссылка' => 'link'
                                ]),
                            Matrix::make('section.translation.data.chips')
                                ->title('"Чипсы"')
                                ->columns([
                                    'Запрос' => 'q',
                                    'Описание' => 'text'
                                ])
                        ]),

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
