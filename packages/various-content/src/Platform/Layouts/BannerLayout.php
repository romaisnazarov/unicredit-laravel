<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Layouts;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Tech\Various\Content\Enums\Banners\BannerHeroTypeTemplate;
use Tech\Various\Content\Enums\Banners\BannerSizeTemplate;
use Tech\Various\Content\Enums\Banners\BannerViewTemplate;
use Tech\Various\Content\Repositories\Banners\BannerRepository;

final class BannerLayout extends Rows
{
    public function __construct(
        private readonly BannerRepository $bannerRepository,
        private readonly ?string          $bannerId,
        private readonly string           $itemKey = 'section',
        private readonly string           $templateEnum = BannerViewTemplate::class,
    ) {
    }

    protected function fields(): iterable
    {
        return array_filter([
            $this->buildBannerSelectionGroup(),
            $this->buildTemplateSelect(),
            $this->buildGradientSwitcher(),
            $this->buildHeroTypeSelect(),
            $this->buildBannerHeightSelect(),
            $this->buildBannerHeightXsSelect(),
            $this->buildSaveButton(),
        ]);
    }

    private function buildBannerSelectionGroup(): Group
    {
        $selectBanner = [
            Select::make('banner')
                ->title('Баннер для добавления')
                ->required()
                ->options($this->bannerRepository->getAll()->pluck('translation_or_default.admin_title_or_default', 'id'))
                ->empty('Не выбрано')
                ->value($this->bannerId)
                ->hr(),
        ];

        $selectBanner[] = $this->bannerId !== null
            ? $this->createEditBannerLink()
            : $this->createNewBannerLink();

        return Group::make($selectBanner)->alignCenter();
    }

    private function createEditBannerLink(): Link
    {
        return Link::make('Редактировать баннер')
            ->route('platform.systems.banner.edit', ['banner' => $this->bannerId])
            ->target('_blank')
            ->icon('bs.pencil');
    }

    private function createNewBannerLink(): Link
    {
        return Link::make('Создать баннер')
            ->route('platform.systems.banner.create')
            ->target('_blank')
            ->icon('bs.pencil');
    }

    private function buildTemplateSelect(): Select
    {
        return Select::make("{$this->itemKey}.template")
            ->title('Шаблон вывода')
            ->fromEnum($this->templateEnum, 'name')
            ->help('Возможны дополнительные настройки баннера. Нажмите "Обновить" для проверки');
    }

    private function buildGradientSwitcher(): ?Switcher
    {
        if (!BannerViewTemplate::hasGradient($this->getTemplate())) {
            return null;
        }

        return Switcher::make("{$this->itemKey}.is_gradient")
            ->title(BannerViewTemplate::isHeroTemplate($this->getTemplate()) ? 'Градиент' : 'Градиент (xs)')
            ->sendTrueOrFalse();
    }

    private function buildHeroTypeSelect(): ?Select
    {
        if (!BannerViewTemplate::isHeroTemplate($this->getTemplate())) {
            return null;
        }

        return Select::make("{$this->itemKey}.translation.settings.additional.hero_type")
            ->title('Тип Hero баннера')
            ->empty('По умолчанию')
            ->fromEnum(BannerHeroTypeTemplate::class, 'name')
            ->help('Только для баннера Hero. Если шаблон - не Hero - выберите "По умолчанию"');
    }

    private function buildBannerHeightSelect(): ?Select
    {
        if (!BannerViewTemplate::isHeroTemplate($this->getTemplate())) {
            return null;
        }

        return Select::make("{$this->itemKey}.translation.settings.additional.size")
            ->title('Размер баннера')
            ->fromEnum(BannerSizeTemplate::class, 'name')
            ->help('Только для баннера Hero. Большой размер только для главных страниц');
    }

    private function buildBannerHeightXsSelect(): ?Switcher
    {
        if (!BannerViewTemplate::byContainerWithSimpleBullets($this->getTemplate())) {
            return null;
        }

        return Switcher::make("{$this->itemKey}.translation.settings.additional.card_banner_long")
            ->title('Высокий баннер в xs')
            ->sendTrueOrFalse();
    }

    private function buildSaveButton(): Button
    {
        return Button::make('Обновить')
            ->type(Color::BASIC)
            ->icon('bs.check-circle')
            ->method('save');
    }

    private function getTemplate(): ?BannerViewTemplate
    {
        $template = $this->query->get("{$this->itemKey}.template") ?? '';

        return BannerViewTemplate::tryFrom($template);
    }
}
