<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views\Dto;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Page\Builder\Model\SiteDictionaries\SiteDictionary;
use Tech\Various\Content\Views\Settings\ProgramListSettings;

/**
 * @implements Arrayable<string, mixed>
 */
final class ProgramsListDto implements Arrayable
{
    /**
     * @param Collection<int, SiteDictionary>|null $dictionary
     */
    public function __construct(
        public string $title,
        public Collection $programs,
        public ?SupportCollection $dictionary = null,
        public SectionSettings|ProgramListSettings|null $settings = null,
        public ?string $id = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'programs' => $this->programs->toArray(),
            'dictionary' => $this->dictionary?->toArray(),
            'settings' => $this->settings,
            'id' => $this->id,
        ];
    }
}
