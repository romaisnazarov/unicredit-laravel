<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Rows;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Various\Content\Services\Documents\DocumentService;
use Tech\Various\Content\Services\ShortCodes\ShortCodeService;
use Tech\Various\Content\Views\Dto\DocumentListDto;
use Tech\Various\Content\Views\Settings\DocumentListSettings;

/**
 * Логика компонента
 *
 * Сначала нужно добавить все документы, и далее в выбранной секции перейти в
 * редактирование динамического контента, там выбрать документы для вывода на страницу и
 * расположить их по сортировке
 * */
final class DocumentListView extends AbstractView
{
    public function __construct(
        private readonly DocumentService $documentService,
        private readonly ShortCodeService $shortCodeService,
    ) {
    }

    public static function name(): string
    {
        return 'Список документов';
    }

    public static function slug(): string
    {
        return 'document-list';
    }

    public function view(Request $request): void
    {
        $locale = app()->getLocale();
        $section = $this->pageSectionBuilder;
        $settings = $section->translation_or_default?->settings;
        $documents = $this->documentService->withCache()->getBySectionBuilderId($this->pageSectionBuilder->getKey(), $locale);

        if ($settings === null || $documents === null || $documents->isEmpty()) {
            return;
        }

        if ($section->translation_or_default?->description) {
            $section->translation_or_default->description = $this->shortCodeService->replaceShortCodes($section->translation_or_default->description);
        }

        $this->setDto(new DocumentListDto(
            documents: $documents,
            settings: new DocumentListSettings($settings),
            title: $section->translation_or_default?->title,
            description: $section->translation_or_default?->description,
            id: $section->id
        ));
        $this->template = 'various-content::components.document-list.base';
    }
    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [
            'Список элементов' => new class () extends Rows {
                protected function fields(): iterable
                {
                    /** @var string $section */
                    $section = $this->query->get('section');
                    return [
                        Link::make('Перейти в динамический список')
                            ->target('_blank')
                            ->route('platform.systems.page.section.document.list', [$section]),
                    ];
                }
            }
        ];
    }
}
