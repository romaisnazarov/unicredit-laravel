<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Collection as SupportCollection;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Support\Facades\Layout;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Various\Content\Enums\Banners\BannerBigCardTemplate;
use Tech\Various\Content\Enums\Banners\BannerContainerTemplate;
use Tech\Various\Content\Enums\Banners\BannerListViewTemplate;
use Tech\Various\Content\Models\Banners\Banner;
use Tech\Various\Content\Platform\Layouts\BannerListListener;
use Tech\Various\Content\Services\Banners\BannerService;
use Tech\Various\Content\Services\Platform\ModelSaver;
use Tech\Various\Content\Services\ShortCodes\ShortCodeService;
use Tech\Various\Content\Views\Dto\BannerListDto;
use Tech\Various\Content\Views\Settings\BannerSettings;

final class BannerListView extends AbstractView
{
    /** @var class-string<BannerListViewTemplate> */
    protected ?string $templateEnum = BannerListViewTemplate::class;

    public function __construct(
        private readonly BannerService $bannerService,
        private readonly ModelSaver $modelSaver,
        private readonly ShortCodeService $shortCodeService,
    ) {
    }

    public static function name(): string
    {
        return 'Список баннеров';
    }

    public static function slug(): string
    {
        return 'banner-list';
    }

    public function view(Request $request): void
    {
        $section = $this->pageSectionBuilder->loadMissing('translation');

        if ($section->translation_or_default === null) {
            $this->fail();
        }

        $banners = $this->bannerService->withCache()->getBySectionBuilderId($section->getKey());

        if ($banners === null || $banners->isEmpty()) {
            $this->fail();
        }

        /** @var BannerListViewTemplate $templateCase */
        $templateCase = $this->defineTemplateCase($this->templateEnum::BASE_CARDS);
        $this->template = $templateCase?->template() ?? '';

        $banners = $this->prepareBanners($banners, $templateCase);
        foreach ($banners as &$banner) {
            if ($banner->translation_or_default?->description) {
                $banner->translation_or_default->description = $this->shortCodeService->replaceShortCodes($banner->translation_or_default->description);
            }
        }

        //todo: count > maxCount не фэилить, а заслаисить (хотя такого кейса не должно быть при наполнении через админ. панель)
        if ($banners->isEmpty() || $banners->count() > $templateCase->maxCount()) {
            $this->fail();
        }
        /** @var Collection<int, Banner> $banners */
        match ($templateCase) {
            $this->templateEnum::BIG_CARDS => $this->bigCardsView($section, $banners),
            $this->templateEnum::SLIDER => $this->setDto(new BannerListDto(
                $banners,
                settings: new BannerSettings($section->translation_or_default->settings)
            )),
            $this->templateEnum::TABS => $this->tabsView($section, $banners),
            $this->templateEnum::TABS_TITLE => $this->tabsView($section, $banners, $section->translation_or_default->title),
            default => $this->setDto(new BannerListDto(
                banners: $banners,
                settings: new BannerSettings($section->translation_or_default->settings),
                title: $section->translation_or_default->title,
                data: $section->translation_or_default->data,
            ))
        };
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [
            'Баннеры' => new BannerListListener($this->templateEnum),
            'Дополнительно' => Layout::rows([
                Group::make([
                    Input::make('section.translation.data.button_caption')
                        ->title('Текст кнопки'),

                    Input::make('section.translation.data.button_link')
                        ->title('Ссылка кнопки'),
                ])->autoWidth()
            ]),
        ];
    }

    public function savePlatform(Request $request, PageSectionBuilder $sectionBuilder): bool
    {
        $data = $request->collect('section');

        $dataForSave = $this->modelSaver->prepareData($data);
        $syncClosure = $this->modelSaver->makeSyncClosure();
        $this->modelSaver->saveFromPlatform($sectionBuilder, $dataForSave, $syncClosure);

        return true;
    }

    public function useFullSectionSave(): bool
    {
        return true;
    }

    private function bigCardsView(
        PageSectionBuilder $section,
        Collection $banners
    ): void {
        if ($banners->count() !== $this->templateEnum::BIG_CARDS->maxCount()) {
            $this->fail();
        }

        $someOneBannerHasAppSettings = $banners->containsStrict(
            static fn (Banner $banner) => $banner->getAttribute('template') === BannerBigCardTemplate::APP->value
        );
        if ($someOneBannerHasAppSettings) {
            $settings = $this->bannerService->getContentSettingsForApp();
        }

        $bannerDto = new BannerListDto(
            $banners,
            settings: new BannerSettings($section->translation_or_default->settings),
            contentSettings: $settings ?? [],
            title: $section->translation_or_default->title
        );

        $this->setDto($bannerDto); //todo: нужен ли заголовок?
    }

    private function tabsView(PageSectionBuilder $section, Collection $banners, ?string $title = null): void
    {
        $someOneBannerHasAppSettings = $banners->containsStrict(
            static fn (Banner $banner) => $banner->getAttribute('template') === BannerContainerTemplate::APP->value
        );
        if ($someOneBannerHasAppSettings) {
            $contentSettings = $this->bannerService->getContentSettingsForApp();
        }

        if ($title === null) {
            $this->setDto(new BannerListDto(
                banners: $banners,
                settings: new BannerSettings($section->translation_or_default->settings),
                contentSettings: $contentSettings ?? [],
                id: $section->id
            )); //todo: нужен ли заголовок?
        } else {
            $this->setDto(new BannerListDto(
                banners: $banners,
                settings: new BannerSettings($section->translation_or_default->settings),
                contentSettings: $contentSettings ?? [],
                title: $title,
                id: $section->id
            ));
        }
    }

    /**
     * @param Collection|SupportCollection<int, Banner> $banners
     * @return SupportCollection<int, Banner>
     */
    private function prepareBanners(Collection|SupportCollection $banners, BannerListViewTemplate $templateCase): SupportCollection
    {
        return $banners->filter(
            static fn (Banner $banner) => $banner->translation_or_default !== null
            && (
                $templateCase->cardTemplateEnum() === null
                || ($banner->getAttribute('template') !== null
                    && $templateCase->cardTemplateEnum()::tryFrom($banner->getAttribute('template')) !== null)
            )
        );
    }
}
