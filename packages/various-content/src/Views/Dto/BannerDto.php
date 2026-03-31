<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views\Dto;

use Illuminate\Contracts\Support\Arrayable;
use Tech\Various\Content\Models\Banners\Banner;
use Tech\Various\Content\Views\Settings\BannerSettings;

/**
 * @implements Arrayable<string, mixed>
 */
final class BannerDto implements Arrayable
{
    public function __construct(
        public Banner $banner,
        public ?BannerSettings $settings,
        public string $title = '',
        public array $contentSettings = [],
        public ?bool $isSiteSectionMainPage = false,
        public string $gradientClass = '',
        public ?string $id = '',
        public ?array $descriptionBullets = [],
    ) {
    }

    public function toArray(): array
    {
        return [
            'banner' => $this->banner->toArray(),
            'title' => $this->title,
            'contentSettings' => $this->contentSettings,
            'settings' => $this->settings,
            'isSiteSectionMainPage' => $this->isSiteSectionMainPage,
            'gradientClass' => $this->gradientClass,
            'id' => $this->id,
            'descriptionBullets' => $this->descriptionBullets,
        ];
    }
}
