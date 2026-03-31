<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Various\Content\Repositories\News\NewsRepository;
use Tech\Various\Content\Services\Editor\EditorService;
use Tech\Various\Content\Services\NavigationChain\NavigationChain;
use Tech\Various\Content\Services\News\NewsDetailService;

class NewDetailView extends AbstractView
{
    public function __construct(
        protected NavigationChain $navigation,
        protected NewsRepository $newRepository,
        protected NewsDetailService $newsDetailService,
        private readonly EditorService $editorService
    ) {
    }

    public static function name(): string
    {
        return 'Детальная новость';
    }

    public static function slug(): string
    {
        return 'new_detail';
    }

    public function view(Request $request): void
    {
        $newsData = $this->newsDetailService->getNewsData($request, $this->navigation);

        $blocks = &$newsData['contents'];
        $this->editorService->prepareFilesForSection($blocks);

        $this->data = [
            'title' => $newsData['title'],
            'picture_detail' => $newsData['picture_detail'],
            'tags' => $newsData['tags'],
            'date' => $newsData['date'],
            'contents' => $newsData['contents'],
            'settings' => $this->pageSectionBuilder->translation_or_default?->settings,
            'id' => $this->pageBuilder->id,
        ];

        $this->replaceSeo([
            '{title}' => $this->data['title'],
        ]);

        $this->template = 'various-content::components.new-detail.base';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [];
    }

    protected function replaceSeo(array $data): void
    {
        $pageFields = [
            'title',
            'description',
        ];

        foreach ($pageFields as $field) {
            $fieldValue = $this->pageBuilder->translation_or_default->getAttribute($field);
            $fieldValue = str_replace(array_keys($data), array_values($data), $fieldValue ?? '');
            $this->pageBuilder->translation_or_default->setAttribute($field, $fieldValue);
        }
    }
}
