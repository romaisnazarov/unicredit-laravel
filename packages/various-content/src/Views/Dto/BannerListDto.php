<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views\Dto;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection as SupportCollection;
use Tech\Various\Content\Models\Banners\Banner;
use Tech\Various\Content\Views\Settings\BannerSettings;

/**
 * @implements Arrayable<string, mixed>
 */
final class BannerListDto implements Arrayable
{
    /**
     * @param SupportCollection<int, Banner> $banners
     * @param list<BannerSettings>|null $contentSettings
     */
    public function __construct(
        public SupportCollection $banners,
        public ?BannerSettings $settings = null,
        public ?array $contentSettings = [],
        public string $title = '',
        public ?array $data = [],
        public ?string $id = '',
    ) {
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'banners' => $this->banners->toArray(),
            'settings' => $this->settings,
            'contentSettings' => $this->contentSettings,
            'data' => $this->data,
            'id' => $this->id,
        ];
    }
}
