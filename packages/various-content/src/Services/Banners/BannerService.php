<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Banners;

use Illuminate\Support\Collection;
use Tech\MainKernel\Traits\Cachable;
use Tech\Page\Builder\Services\Settings\SettingService;
use Tech\Various\Content\Models\Banners\PageSectionBuilderBanner;
use Tech\Various\Content\Repositories\Banners\BannerRepository;
use Tech\Various\Content\Repositories\Banners\PageSectionBuilderBannerRepository;
use DB;
use Tech\Various\Content\Repositories\Information\InformationItemBannerRepository;
use Throwable;

final readonly class BannerService
{
    use Cachable;

    private const string CACHE_KEY = 'banner';

    public function __construct(
        private BannerRepository                   $bannerRepository,
        private PageSectionBuilderBannerRepository $sectionBuilderBannerRepository,
        private InformationItemBannerRepository    $informationItemBannerRepository,
        private SettingService                     $settingService,
    ) {
    }

    public function getBySectionBuilderId(string $sectionId): ?Collection
    {
        $sectionBanners = $this->sectionBuilderBannerRepository->getBannersIdBySectionId($sectionId);
        if ($sectionBanners->isEmpty()) {
            return null;
        }

        $bannersId = $sectionBanners->pluck('banner_id')->toArray();
        $banners = $this->bannerRepository->getById($bannersId)->keyBy('id');

        if ($banners->isEmpty()) {
            return null;
        }

        return $sectionBanners->map(
            static fn (PageSectionBuilderBanner $sectionBanner) => $banners->get($sectionBanner->banner_id)
                ->setAttribute('template', $sectionBanner->template)
        );
    }

    /**
     * @throws Throwable
     */
    public function syncBySectionBuilderId(string $sectionId, array $bannersId): bool
    {
        $sectionBanners = $this->sectionBuilderBannerRepository->getBySectionId($sectionId);

        DB::transaction(function () use ($sectionId, $sectionBanners, $bannersId): void {
            if ($sectionBanners->isNotEmpty()) {
                $this->sectionBuilderBannerRepository->multiDelete($sectionBanners->pluck('id')->toArray());
            }

            $bannersInsert = [];
            foreach ($bannersId as $k => $bannerId) {
                $bannersInsert[] = [
                    'page_section_builder_id' => $sectionId,
                    'banner_id' => $bannerId,
                    'sort' => $k
                ];
            }

            $this->sectionBuilderBannerRepository->multiInsert($bannersInsert);
        });

        return true;
    }

    public function getByInformationItemId(string $informationItemId): ?Collection
    {
        $sectionBanners = $this->informationItemBannerRepository->getByInformationItemId($informationItemId);
        if ($sectionBanners->isEmpty()) {
            return null;
        }

        $bannersId = $sectionBanners->pluck('banner_id')->toArray();

        $banners = $this->bannerRepository->getById($bannersId)->keyBy('id');

        if ($banners->isEmpty()) {
            return null;
        }

        return $sectionBanners->map(static fn ($sectionDocument) => $banners->get($sectionDocument->getAttribute('banner_id')));
    }

    public function getContentSettingsForApp(): array
    {
        return $this->settingService->getMultiple([
            'mobile_app_appstore_link',
            'mobile_app_play_market_link',
            'mobile_app_huawei_link',
            'mobile_app_qr_picture',
            'mobile_app_qr_title'
        ], app()->getLocale());
    }
}
