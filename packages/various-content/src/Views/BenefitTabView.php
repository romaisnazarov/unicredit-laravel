<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Rows;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Various\Content\Repositories\Banners\BannerRepository;

final class BenefitTabView extends AbstractView
{
    public function __construct(
        protected BannerRepository $bannerRepository,
    ) {
    }

    public static function name(): string
    {
        return 'Список преимуществ с табами';
    }

    public static function slug(): string
    {
        return 'benefit-tabs';
    }

    public function view(Request $request): void
    {
        $this->template = 'various-content::components.benefit-tabs.base';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [
            'Список элементов' => new class () extends Rows {
                protected function fields(): iterable
                {
                    /** @var string $section */
                    $section = $this->query['section'];
                    return [
                        Link::make('Перейти в динамический список')
                            ->target('_blank')
                            ->route('platform.systems.page.section.banner.list', [$section]),
                    ];
                }
            }
        ];
    }
}
