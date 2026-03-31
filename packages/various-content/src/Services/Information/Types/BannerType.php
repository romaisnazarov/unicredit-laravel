<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use Orchid\Screen\Layout;
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Page\Builder\Services\Settings\SettingService;
use Tech\Various\Content\Enums\Banners\BannerViewTemplate;
use Tech\Various\Content\Models\Banners\Banner;
use Tech\Various\Content\Platform\Layouts\BannerLayout;
use Tech\Various\Content\Platform\Layouts\SectionStyleLayout;
use Tech\Various\Content\Repositories\Banners\BannerRepository;
use Tech\Various\Content\Services\Banners\BannerService;
use Tech\Various\Content\Views\Dto\BannerDto;
use Tech\Various\Content\Views\Settings\BannerSettings;

final class BannerType extends AbstractType
{
    public function __construct(
        private readonly BannerRepository $bannerRepository,
        private readonly BannerService    $bannerService,
        private readonly SettingService   $settingService,
    ) {
    }

    public function getPlatformLayout(): Layout|array|null
    {
        $bannerId = $this->bannerService->getByInformationItemId($this->item->getKey())?->first()?->id;
        return [
            'Баннер' => new BannerLayout($this->bannerRepository, $bannerId, 'item'),
            'Общая стилизация секции' => new SectionStyleLayout('item')
        ];
    }

    public function previewContentPlatform(): string
    {
        if ($this->item->id) {
            $title = $this->bannerService->getByInformationItemId($this->item->getKey())?->first()?->translation_or_default?->title;
        }

        return $title ?? '';
    }

    public function getView(): ViewTypeDto
    {
        if ($this->item?->tod?->settings === null || !($this->item->tod->settings instanceof SectionSettings)) {
            $this->fail();
        }

        $banners = $this->bannerService->getByInformationItemId($this->item->getKey());

        $template = $this->item->template
            ? BannerViewTemplate::tryFrom($this->item->template)
            : BannerViewTemplate::BASE;

        if ($banners === null || $banners->first() === null) {
            $this->fail();
        }

        /** @var Banner $banner */
        $banner = $banners->first();

        if (!empty($banner->settingIcon !== null)) {
            $iconSettingByLocale = $this->settingService->getValueBySetting($banner->settingIcon);
            $banner->translation_or_default->setAttribute('icon_setting', $iconSettingByLocale);
        }

        if (BannerViewTemplate::isAppTemplate($template)) {
            $contentSettings = $this->bannerService->getContentSettingsForApp();
        }

        $pageId = request()->route()?->bindingFields()['page_id'] ?? null;
        return new ViewTypeDto($template?->template() ?? '', [
            'dto' => new BannerDto(
                $banner,
                settings: new BannerSettings($this->item->tod->settings, $pageId),
                contentSettings: $contentSettings ?? [],
                id: $banner->id,
            )
        ]);
    }
}
