<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Tech\Icons\Models\Icon;
use Tech\Icons\Orchid\Screens\Fields\IconSelect;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Various\Content\Enums\FaqTemplate;
use Tech\Various\Content\Services\ShortCodes\ShortCodeService;
use Tech\Various\Content\Views\Dto\ApprecriationDto;

class FaqView extends AbstractView
{
    public function __construct(
        private readonly ShortCodeService $shortCodeService,
    ) {
    }

    public static function name(): string
    {
        return 'Часто задаваемые вопросы';
    }

    public static function slug(): string
    {
        return 'faq-list';
    }

    public function view(Request $request): void
    {
        $section = $this->pageSectionBuilder;
        $data = $section->translation_or_default?->data;

        $blocks = $data['questions'] ?? [];

        $hasItemTitle = array_filter($blocks, static fn ($item) => isset($item['title']) && $item['title'] !== null);
        $chunk = 'rows';

        if (count($hasItemTitle)) {
            usort($blocks, static fn ($a, $b) => $a['sort'] <=> $b['sort']);

            $grouped = [];
            $currentTitle = null;

            foreach ($blocks as $item) {
                if (!empty($item['title'])) {
                    $currentTitle = $this->shortCodeService->replaceShortCodes($item['title']);
                    $currentIcon = $item['icon'] ?? null;
                    $currentSort = $item['sort'] ?? null;
                    $grouped[$currentTitle] = [
                        'icon' => $currentIcon,
                        'sort' => $currentSort,
                        'items' => []
                    ];
                    continue;
                }

                if ($currentTitle) {
                    $item['question'] = $item['question'] ? $this->shortCodeService->replaceShortCodes($item['question']) : $item['question'];
                    $item['answer'] = $item['answer'] ? $this->shortCodeService->replaceShortCodes($item['answer']) : $item['answer'];
                    $grouped[$currentTitle]['items'][] = $item;
                }
            }

            $blocks = $grouped;
            $chunk = 'faq_heading';
        }

        $this->setDto(new ApprecriationDto(
            title: $section->translation_or_default->title,
            items: $blocks,
            chunk_name: $chunk,
            settings: $section->translation_or_default?->settings,
            id: $section->id
        ));

        $this->template = isset($section->template)
            ? FaqTemplate::tryFrom($section->template)?->template()
            : FaqTemplate::MAIN->template();
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [
            'Вопросы' => new class () extends Rows {
                protected function fields(): iterable
                {
                    return array_filter([
                        Matrix::make('section.translation.data.questions')
                            ->title(__(sprintf('Вопросы')))
                            ->columns([
                                'Иконка' => 'icon',
                                'Заголовок группы' => 'title',
                                'Вопрос' => 'question',
                                'Ответ' => 'answer',
                                'Сортировка' => 'sort'
                            ])->fields([
                                'icon' => IconSelect::make()
                                    ->fromModel(Icon::class, 'name', 'slug')
                                    ->empty('Не выбрана'),
                            ]),
                        Button::make(__('Save'))
                            ->type(Color::BASIC)
                            ->icon('bs.check-circle')
                            ->method('save')
                    ]);
                }
            },
            'Шаблон' => new class () extends Rows {
                protected function fields(): iterable
                {
                    return [
                        Select::make('section.template')
                            ->title('Шаблон вывода')
                            ->fromEnum(FaqTemplate::class, 'name'),
                    ];
                }
            },
        ];
    }
}
