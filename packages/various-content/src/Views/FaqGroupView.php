<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Various\Content\Enums\FaqGroupTemplate;
use Tech\Various\Content\Platform\Layouts\Faq\FaqLayout;
use Tech\Various\Content\Platform\Layouts\Faq\FaqTemplateLayout;
use Tech\Various\Content\Repositories\Faq\PageSectionBuilderFaqGroupRepository;
use Tech\Various\Content\Repositories\Faq\FaqGroupRepository;
use Tech\Various\Content\Services\Faq\FaqService;
use Throwable;

class FaqGroupView extends AbstractView
{
    /** @var class-string<FaqGroupTemplate> */
    protected ?string $templateEnum = FaqGroupTemplate::class;
    public function __construct(
        protected FaqGroupRepository                   $repository,
        protected PageSectionBuilderFaqGroupRepository $sectionBuilderFaqGroupRepository,
        protected FaqService                           $service,
    ) {
    }

    public static function name(): string
    {
        return 'Аккордеоны';
    }

    public static function slug(): string
    {
        return 'faq_group';
    }

    public function view(Request $request): void
    {
        $items = $this->service->withCache()->getBySectionBuilderId($this->pageSectionBuilder->getKey());

        if ($items === null) {
            return;
        }

        $template = $this->pageSectionBuilder->template
            ? $this->templateEnum::tryFrom($this->pageSectionBuilder->template)
            : FaqGroupTemplate::MAIN;

        $this->data = [
            'title' => $this->pageSectionBuilder?->getAttribute('translation_or_default')?->getAttribute('title'),
            'items' => $items,
            'settings' => $this->pageSectionBuilder->translation_or_default?->settings,
            'id' => $this->pageSectionBuilder->id,
        ];

        $this->template = $template?->template() ?? '';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        $itemId = $this->sectionBuilderFaqGroupRepository
            ->getBySectionId(
                $sectionBuilder->getKey()
            )?->first()?->getAttribute('faq_group_id');

        return [
            'Шаблон' => new FaqTemplateLayout(),
            'Элемент' => new FaqLayout($this->repository, $itemId)
        ];
    }

    /**
     * @throws Throwable
     */
    public function savePlatform(Request $request, PageSectionBuilder $sectionBuilder): bool
    {
        $this->service->syncBySectionBuilderId($sectionBuilder->getKey(), [
            $request->get('faq_group'),
        ]);
        return true;
    }
}
