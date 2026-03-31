<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Orchid\Screen\Fields\Select;
use Orchid\Support\Facades\Layout;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Various\Content\Enums\TemplatePageSectionHeaderTemplate;
use Tech\Various\Content\Platform\Layouts\SectionStyleLayout;

final class TemplatePageSectionHeaderView extends AbstractView
{
    public function __construct(
    ) {
    }

    public static function name(): string
    {
        return 'Заголовок секции для страницы шаблонов';
    }

    public static function slug(): string
    {
        return 'template-page-section-title';
    }

    public function view(Request $request): void
    {
        $section = $this->pageSectionBuilder;
        $settings = $this->pageSectionBuilder->translation_or_default?->settings;

        $this->data = [
            'id' => $section->id,
            'title' => $section->loadMissing('tod')->tod?->title,
            'settings' => $settings,
        ];

        $this->template = TemplatePageSectionHeaderTemplate::tryFrom($section->template)->template();
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [
            'Общая стилизация секции' => new SectionStyleLayout(),
            'Шаблон' => Layout::rows([
                Select::make('section.template')
                    ->title('Шаблон вывода')
                    ->empty()
                    ->value(TemplatePageSectionHeaderTemplate::MAIN->value)
                    ->fromEnum(TemplatePageSectionHeaderTemplate::class, 'name')
            ]),
        ];
    }
}
