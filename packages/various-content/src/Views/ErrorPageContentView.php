<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Page\Builder\Services\SiteDictionaryService;
use Tech\Various\Content\Enums\ErrorPageTemplate;

final class ErrorPageContentView extends AbstractView
{
    public function __construct(
        private readonly SiteDictionaryService $dictionaryService
    ) {
    }

    public static function name(): string
    {
        return 'Контент страницы ошибки';
    }

    public static function slug(): string
    {
        return 'error-page-content';
    }

    public function view(Request $request): void
    {
        $section = $this->pageSectionBuilder;
        $sectionTod = $this->pageSectionBuilder->translation_or_default;

        if ($sectionTod === null) {
            $this->fail();
        }

        $dictionary = $this->dictionaryService->getMapByCodes(['to-home']);

        $this->data = [
            'title' => $sectionTod->data['title'] ?? $sectionTod->title,
            'description' => $sectionTod->data['description'] ?? '',
            'dictionary' => $dictionary
        ];

        $this->template = ErrorPageTemplate::templateFromContentOrDefault($section->template);
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [
            'Контент' => new class () extends Rows {
                protected function fields(): iterable
                {
                    return [
                        TextArea::make('section.translation.data.title')
                            ->title('Заголовок')
                            ->required()
                            ->rows(3),

                        TextArea::make('section.translation.data.description')
                            ->title('Описание')
                            ->rows(6),

                        Button::make(__('Save'))
                            ->type(Color::BASIC)
                            ->icon('bs.check-circle')
                            ->method('save')
                    ];
                }
            },
            'Шаблон' => Layout::rows([
                Select::make('section.template')
                    ->title('Шаблон вывода')
                    ->empty()
                    ->fromEnum(ErrorPageTemplate::class, 'name')
            ]),
        ];
    }
}
