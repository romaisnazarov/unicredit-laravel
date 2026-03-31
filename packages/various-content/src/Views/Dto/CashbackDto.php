<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views\Dto;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Database\Eloquent\Collection;
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Various\Content\Models\Partner\Partner;

/**
 * @implements Arrayable<string, mixed>
 */
final class CashbackDto implements Arrayable
{
    /**
     * @param Collection<int, Partner> $partners
     */
    public function __construct(
        public string $title,
        public Collection $partners,
        public ?string $description = null,
        public ?string $mainTitle = null,
        public ?string $mainAccent = null,
        public ?string $mainDescription = null,
        public ?string $partnersTitle = null,
        public ?string $partnersTooltip = null,
        public ?SectionSettings $settings = null,
        public ?string $id = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'partners' => $this->partners->toArray(),
            'description' => $this->description,
            'mainTitle' => $this->mainTitle,
            'mainAccent' => $this->mainAccent,
            'mainDescription' => $this->mainDescription,
            'partnersTitle' => $this->partnersTitle,
            'partnersTooltip' => $this->partnersTooltip,
            'settings' => $this->settings,
            'id' => $this->id,
        ];
    }
}
