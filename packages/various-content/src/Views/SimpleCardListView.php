<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Various\Content\Enums\SimpleCardTemplate;
use Tech\Various\Content\Services\ShortCodes\ShortCodeService;
use Tech\Various\Content\Views\Dto\ApprecriationDto;

final class SimpleCardListView extends AbstractView
{
    public function __construct(
        private ShortCodeService $shortCodeService,
    ) {
    }

    public static function name(): string
    {
        return 'Список простых карточек';
    }

    public static function slug(): string
    {
        return 'simple-card-list';
    }

    public function view(Request $request): void
    {
        $section = $this->pageSectionBuilder;
        $data = $section->translation_or_default?->data;
        $texts = $data['simple-card-list']['texts'] ?? [];

        /** @var SectionSettings|null $settings */
        $settings = $this->pageSectionBuilder->translation_or_default?->settings;

        $this->replaceShortCodes($texts);

        $this->setDto(new ApprecriationDto(
            title: $section->translation_or_default->title,
            items: $texts,
            settings: $settings,
            id: $section->id
        ));

        $this->template = isset($section->template)
            ? SimpleCardTemplate::tryFrom($section->template)?->template()
            : SimpleCardTemplate::MAIN->template();
    }

    private function replaceShortCodes(array &$texts): void
    {
        foreach ($texts as &$text) {
            foreach ($text as &$item) {
                $item = $this->shortCodeService->replaceShortCodes($item);
            }
        }
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [
            'Список элементов' => new class ($sectionBuilder) extends Rows {
                public function __construct(protected ?PageSectionBuilder $sectionBuilder)
                {
                }

                protected function fields(): iterable
                {
                    return [
                        Select::make('section.template')
                            ->title('Шаблон вывода')
                            ->fromEnum(SimpleCardTemplate::class, 'name'),

                        Matrix::make('section.translation.data.simple-card-list.texts')
                            ->columns([
                                'Заголовок' => 'title',
                                'Текст' => 'text',
                                'Саб текст' => 'sub_text',
                            ]),
                    ];
                }
            },
        ];
    }
}
