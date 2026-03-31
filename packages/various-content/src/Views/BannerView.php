<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Page\Builder\Services\Settings\SettingService;
use Tech\Various\Content\Enums\Banners\BannerViewTemplate;
use Tech\Various\Content\Models\Banners\Banner;
use Tech\Various\Content\Platform\Layouts\BannerLayout;
use Tech\Various\Content\Repositories\Banners\BannerRepository;
use Tech\Various\Content\Repositories\Banners\PageSectionBuilderBannerRepository;
use Tech\Various\Content\Services\Banners\BannerService;
use Tech\Various\Content\Services\ShortCodes\ShortCodeService;
use Tech\Various\Content\Views\Dto\BannerDto;
use Tech\Various\Content\Views\Settings\BannerSettings;
use Throwable;

final class BannerView extends AbstractView
{
    protected ?string $templateEnum = BannerViewTemplate::class;

    public function __construct(
        private readonly BannerRepository $bannerRepository,
        private readonly BannerService $bannerService,
        private readonly PageSectionBuilderBannerRepository $pageSectionBuilderBannerRepository,
        private readonly SettingService $settingService,
        private readonly ShortCodeService $shortCodeService,
    ) {
    }

    public static function name(): string
    {
        return 'Баннер';
    }

    public static function slug(): string
    {
        return 'banner';
    }

    public function view(Request $request): void
    {
        $section = $this->pageSectionBuilder;
        $banners = $this->bannerService->withCache()->getBySectionBuilderId($section->getKey());
        if (
            $section->translation_or_default === null
            || !($section->translation_or_default->settings instanceof SectionSettings)
            || $banners === null
            || $banners->first() === null
        ) {
            return;
        }

        $template = $this->pageSectionBuilder->template
            ? $this->templateEnum::tryFrom($this->pageSectionBuilder->template)
            : BannerViewTemplate::BASE;

        $gradientClass = $this->pageSectionBuilder->is_gradient ? $template->gradient() : '';

        /** @var Banner $banner */
        $banner = $banners->first();
        $bannerTod =  $banner->translation_or_default;
        if (!empty($banner->settingIcon !== null)) {
            $iconSettingByLocale = $this->settingService->getValueBySetting($banner->settingIcon);
            $bannerTod->setAttribute('icon_setting', $iconSettingByLocale);
            $bannerTod->setAttribute('icon_text', $banner->settingIcon->tod?->value['image_text'] ?? null);
        }

        if (BannerViewTemplate::isAppTemplate($template)) {
            $contentSettings = $this->bannerService->getContentSettingsForApp();
        }

        if ($bannerTod?->description) {
            $bannerTod->description = $this->shortCodeService->replaceShortCodes($banner->translation_or_default->description);
        }

        $descriptionBullets = [];
        if (!empty($bannerTod?->data)) {
            $descriptionBullets = $bannerTod?->data['description_bullets'] ?? [];
        }


        $this->setDto(new BannerDto(
            $banner,
            settings: new BannerSettings($section->translation_or_default?->settings, $this->pageBuilder->getKey() ?? null),
            contentSettings: $contentSettings ?? [],
            gradientClass: $gradientClass,
            id: $section->id,
            descriptionBullets: $descriptionBullets,
        ));

        $this->template = $template?->template() ?? '';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        $bannerId = $this->pageSectionBuilderBannerRepository->getBySectionId($sectionBuilder->getKey())?->first()?->banner_id;

        return [
            'Баннер' => new BannerLayout($this->bannerRepository, $bannerId, templateEnum: $this->templateEnum),
        ];
    }

    /**
     * @throws Throwable
     */
    public function savePlatform(Request $request, PageSectionBuilder $sectionBuilder): bool
    {
        //todo: refactor
        parent::savePlatform($request, $sectionBuilder);
        $this->bannerService->syncBySectionBuilderId($sectionBuilder->getKey(), [
            $request->get('banner')
        ]);

        return true;
    }

    public function useFullSectionSave(): bool
    {
        return true;
    }
}
