<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Layouts;

use Illuminate\Http\Request;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Listener;
use Orchid\Screen\Repository;
use Orchid\Support\Facades\Layout;
use Tech\Various\Content\Enums\Banners\BannerListViewTemplate;
use Tech\Various\Content\Enums\Banners\BannerSizeTemplate;

final class BannerListListener extends Listener
{
    /**
     * @param class-string $templateEnum
     */
    public function __construct(
        private readonly string $templateEnum = BannerListViewTemplate::class,
    ) {
    }

    /**
     * List of field names for which values will be listened.
     *
     * @var string[]
     */
    protected $targets = [
        'section.template',
    ];

    /**
     * @return \Orchid\Screen\Layout[]|string[]
     */
    protected function layouts(): iterable
    {
        $section = $this->query['section'];
        $template = $section->template;
        $maxCount = $this->query->get('cards.maxCount') ?? $this->getMaxCountByTemplate($template);
        $showLink = $template || $this->query->get('cards.showLink') === true;

        $templateCase = $template ? $this->templateEnum::tryFrom($template) : BannerListViewTemplate::SLIDER;
        $showColumns = $templateCase === $this->templateEnum::BASE_CARDS || $this->query->get('cards.showColumns') === true;
        $showSize = $templateCase === $this->templateEnum::SLIDER;

        return [
            Layout::rows([
                Select::make('section.template')
                    ->title('Шаблон вывода')
                    ->required()
                    ->canSee(!empty($this->templateEnum))
                    ->fromEnum($this->templateEnum, 'name')
                    ->empty()
                    ->help('Ссылка на элементы появится только после выбора шаблона. '
                        .'От шаблона зависит максимальное возможное количество элементов и варианты их шаблонов'),

                Select::make('section.translation.settings.count_columns')
                    ->title('Кол-во колонок')
                    ->options([
                        2 => 2,
                        3 => 3
                    ])
                    ->canSee($showColumns),


                Select::make('section.translation.settings.additional.size')
                    ->title('Размер списка баннеров')
                    ->fromEnum(BannerSizeTemplate::class, 'name')
                    ->value(BannerSizeTemplate::BIG)
                    ->canSee($showSize),

                Link::make('Перейти в динамический список элементов')
                    ->target('_blank')
                    ->route('platform.systems.page.section.banner.list', [
                        'section' => $section->id,
                        'templateList' => $section->template,
                        'maxCount' => $maxCount,
                    ])
                    ->canSee($showLink),

            ]),
        ];
    }

    private function getMaxCountByTemplate(?string $templateValue): ?int
    {
        if (empty($templateValue)) {
            return null;
        }

        $template = $this->templateEnum::tryFrom($templateValue);

        return match ($template) {
            $this->templateEnum::BIG_CARDS => 2,
            $this->templateEnum::TABS => 4,
            default => null,
        };
    }

    public function handle(Repository $repository, Request $request): Repository
    {
        $template = $request->input('section.template');
        if (empty($template)) {
            return $repository;
        }
        $repository->get('section')->template = $template;
        $repository->set('cards.showLink', true);
        $repository->set('cards.showColumns', true);
        $maxCount = $this->getMaxCountByTemplate($template);
        $repository->set('cards.maxCount', $maxCount);

        return $repository;
    }
}
