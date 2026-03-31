<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Page\Builder\Services\SiteDictionaryService;
use Tech\Various\Content\Enums\Information\InformationTemplate;
use Tech\Various\Content\Enums\TabsType;
use Tech\Various\Content\Platform\Layouts\SectionStyleLayout;
use Tech\Various\Content\Repositories\Information\PageSectionBuilderInformationRepository;
use Tech\Various\Content\Repositories\Information\InformationRepository;
use Tech\Various\Content\Services\Information\InformationService;
use Tech\Various\Content\Views\Dto\InformationDto;
use Throwable;

/**
 * Очередность миграций
 *
 * 1. Табы migrator:create-migration --name=some_name  --slug=information-tab --params=
 * 2. Информация migrator:create-migration --name=some_name  --slug=information --params=
 * 3. Сортировка табов в информации migrator:create-migration --name=some_name  --slug=information-tab-sort --params=
 * 4. Itemы информации migrator:create-migration --name=some_name  --slug=information-item --params=
 * 5. Привязка документов и айтемов (если были добавлены документы, не забыть сделать миграцию для доков) migrator:create-migration --name=some_name  --slug=information-item-document --params=
 * 6. Привязка программ и айтемов (если были добавлены программы, не забыть сделать миграцию для программ) migrator:create-migration --name=some_name  --slug=information-item-program --params=
 * 7. Привязка информации к секции (сделать миграцию для секций страницы перед этим) migrator:create-migration --name=some_name  --slug=page-section-builder-information --params=
 * */
class InformationView extends AbstractView
{
    protected ?string $templateEnum = InformationTemplate::class;

    protected const array DICTIONARY_KEYS = [
        'more', 'show_more'
    ];

    public function __construct(
        protected PageSectionBuilderInformationRepository $sectionBuilderInformationRepository,
        protected InformationService                      $informationService,
        protected InformationRepository                   $informationRepository,
        protected SiteDictionaryService                   $dictionaryService,
    ) {
    }

    public static function name(): string
    {
        return 'Информация';
    }

    public static function slug(): string
    {
        return 'information';
    }

    /**
     * @throws BindingResolutionException
     */
    public function view(Request $request): void
    {
        $information_id = $this->sectionBuilderInformationRepository->getBySectionId($this->pageSectionBuilder->id)?->first()?->getAttribute('information_id');

        $section = $this->pageSectionBuilder;
        /** @var SectionSettings|null $settings */
        $settings = $section->translation_or_default?->settings;

        if ($information_id) {
            $information = $this->informationRepository->getById($information_id);
        }

        $dictionary = $this->dictionaryService->getMapByCodes(self::DICTIONARY_KEYS);

        $this->setDto(new InformationDto(
            info: $this->informationService->getBySectionBuilderId($section->getKey()),
            title: $section->translation_or_default?->title,
            tab_count: $information->tab_count ?? null,
            tab_mobile_type: $information->tab_mobile_type ?? TabsType::default()->value,
            hide_caption: $information->hide_caption ?? null,
            dictionary: $dictionary,
            settings: $settings,
            section_id: $section->getKey(),
        ));

        $template = $this->pageSectionBuilder->template
            ? $this->templateEnum::tryFrom($this->pageSectionBuilder->template)
            : $this->templateEnum::LIGHT;

        $this->template = $template?->template() ?? '';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        $itemId = $this->sectionBuilderInformationRepository->getBySectionId($sectionBuilder->getKey())?->first()?->getAttribute('information_id');

        return [
            'Информация' => new class ($this->informationRepository, $itemId, $this->templateEnum) extends Rows {
                public function __construct(
                    protected InformationRepository $informationRepository,
                    protected ?string               $itemId,
                    protected ?string               $templateEnum = null
                ) {
                }

                protected function fields(): iterable
                {
                    return [
                        Group::make([
                            Select::make('item')
                                ->title('Элемент для добавления')
                                ->required()
                                ->empty('Не выбрано')
                                ->options($this->informationRepository->getAll()->pluck('title', 'id'))
                                ->value($this->itemId),
                            Link::make('Редактировать информационный элемент')
                                ->when($this->itemId !== null, function (Link $link): void {
                                    $link->route('platform.systems.information.edit', ['information' => $this->itemId]);
                                })
                                ->canSee($this->itemId !== null)
                                ->target('_blank')
                                ->icon('bs.pencil'),
                            Link::make('Создать информационный элемент')
                                ->canSee($this->itemId === null)
                                ->href(route('platform.systems.information.create'))
                                ->target('_blank')
                                ->icon('bs.pencil'),
                        ])->alignCenter(),

                        Select::make('section.template')
                            ->title('Шаблон вывода')
                            ->canSee($this->templateEnum !== null)
                            ->fromEnum($this->templateEnum, 'name'),

                        Button::make(__('Save'))
                            ->type(Color::BASIC)
                            ->icon('bs.check-circle')
                            ->method('save')
                    ];
                }
            },
            'Общая стилизация секции' => new SectionStyleLayout()
        ];
    }


    /**
     * @throws Throwable
     */
    public function savePlatform(Request $request, PageSectionBuilder $sectionBuilder): bool
    {
        $this->informationService->syncBySectionBuilderId($sectionBuilder->getKey(), [
            $request->get('item')
        ]);
        return true;
    }
}
