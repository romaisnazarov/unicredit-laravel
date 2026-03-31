<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Page\Builder\Services\SiteDictionaryService;
use Tech\Various\Content\Filters\NewsFilter;
use Tech\Various\Content\Models\News\News;
use Tech\Various\Content\Repositories\News\NewsRepository;
use Tech\Various\Content\Views\Dto\NewsListDto;

final class NewsListView extends AbstractView
{
    private int $limit = 5;

    protected const array DICTIONARY_KEYS = [
        'all_news', 'read'
    ];

    public function __construct(
        protected NewsRepository        $newsRepository,
        protected SiteDictionaryService $dictionaryService,
    ) {
    }

    public static function name(): string
    {
        return 'Список новостей';
    }

    public static function slug(): string
    {
        return 'news-list';
    }

    public function view(Request $request): void
    {
        $section = $this->pageSectionBuilder;
        $section->load('tod');

        $filter = new NewsFilter(queryParams: [
            'active' => true,
            'limit' => $this->limit,
            'with_attachments' => true,
        ]);

        $news = $this->newsRepository->getByFilter($filter);

        if ($section->tod === null || $news->isEmpty()) {
            return;
        }

        /** @var News $firstNews */
        $firstNews = $news->shift();

        $dictionary = collect($this->dictionaryService->getMapByCodes(self::DICTIONARY_KEYS));

        $this->setDto(new NewsListDto(
            title: $section->tod->title,
            firstNews: $firstNews,
            news: $news,
            dictionary: $dictionary,
            settings: $section->translation_or_default?->settings,
            id: $section->id
        ));

        $this->template = 'various-content::components.news-list.base';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [];
    }
}
