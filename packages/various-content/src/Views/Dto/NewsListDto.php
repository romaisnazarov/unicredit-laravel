<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views\Dto;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Page\Builder\Model\SiteDictionaries\SiteDictionary;
use Tech\Various\Content\Models\News\News;

/**
 * @implements Arrayable<string, mixed>
 */
final class NewsListDto implements Arrayable
{
    /**
     * @param Collection<int, News> $news
     * @param Collection<int, SiteDictionary> $dictionary
     */
    public function __construct(
        public string $title,
        public News $firstNews,
        public Collection $news,
        public SupportCollection $dictionary,
        public SectionSettings $settings,
        public ?string $id = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'firstNews' => $this->firstNews->toArray(),
            'news' => $this->news->toArray(),
            'dictionary' => $this->dictionary->toArray(),
            'settings' => $this->settings,
            'id' => $this->id,
        ];
    }
}
