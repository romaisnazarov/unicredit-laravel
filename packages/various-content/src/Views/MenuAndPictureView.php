<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Collection as SupportCollection;
use My\Module\Nestedset\Collection as NestedsetCollection;
use My\Module\Nestedset\QueryBuilder;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\Page\Builder\Enums\Menu\BodyPosition;
use Tech\Page\Builder\Enums\Menu\FooterPosition;
use Tech\Page\Builder\Model\Menu\Menu;
use Tech\Page\Builder\Model\Menu\MenuType;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilderTranslation;
use Tech\Page\Builder\Repositories\Menu\MenuTypeRepository;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Various\Content\Enums\Classes\BreakpointType;
use Tech\Various\Content\Services\Platform\ModelSaver;
use Tech\Various\Content\Services\ShortCodes\ShortCodeService;
use Tech\Various\Content\Views\Dto\MenuAndPictureDto;

final class MenuAndPictureView extends AbstractView
{
    public function __construct(
        private readonly MenuTypeRepository $menuTypeRepository,
        private readonly ModelSaver $modelSaver,
        private readonly ShortCodeService $shortCodeService,
    ) {
    }

    public static function name(): string
    {
        return 'Меню и Изображение';
    }

    public static function slug(): string
    {
        return 'menu-and-picture';
    }

    public function view(Request $request): void
    {
        $section = $this->pageSectionBuilder;

        $this->pageSectionBuilder->load([
            'pivot_menu_types'
        ]);

        $menuType = $this->pageSectionBuilder
            ->menu_types()
            ->wherePivot('position', BodyPosition::FIRST->value)
            ->withWhereHas(
                'menu_items',
                static fn (HasOne|Menu|Relation|QueryBuilder $q) => $q->withWhereHas('translation_or_default')
                    ->where('active', true)
                    ->orderBy('sort')
            )
            ->first();

        if ($menuType !== null) {
            $menu = $this->prepareMenu($menuType->menu_items);
        }

        $tod = $section->translation_or_default;
        $sectionData = $tod?->data[self::slug()] ?? [];
        $menuAndPicture = (object) $sectionData;
        if ($tod?->description) {
            $tod->description = $this->shortCodeService->replaceShortCodes($tod->description);
        }

        $this->setDto(new MenuAndPictureDto(
            title: $tod->title,
            description: $tod->description,
            picture: $tod->picture(),
            button_caption: $menuAndPicture->button_caption ?? null,
            button_link: $menuAndPicture->button_link ?? null,
            menu: $menu ?? collect(),
            settings: $tod?->settings,
            id: $section->id,
        ));

        $this->template = 'various-content::components.menu-and-picture.base';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        $sectionBuilder->loadMissing('menu_types');
        $sectionBuilder->loadMissing('pivot_menu_types');
        $sectionBuilder->loadMissing('translation');
        $menuTypeValues = $sectionBuilder->pivot_menu_types->pluck('menu_type_id', 'position');
        $menuTypes = $this->menuTypeRepository->getAll(['id', 'title']);

        return [
            'Дополнительные данные' => new class ($menuTypeValues, $menuTypes, static::slug()) extends Rows {
                /**
                 * @param SupportCollection<value-of<FooterPosition>, string>|null $menuTypeValues
                 * @param Collection<int, MenuType> $menuTypes
                 */
                public function __construct(
                    private readonly ?SupportCollection $menuTypeValues,
                    private readonly Collection $menuTypes,
                    private readonly string $slug,
                ) {
                }

                protected function fields(): iterable
                {
                    $this->query['section']['menu_types'] = $this->menuTypeValues?->toArray();

                    $slug = $this->slug;
                    return [
                        Select::make('section.menu_types.'.BodyPosition::FIRST->value)
                            ->title('Левое меню')
                            ->options($this->menuTypes->pluck('title', 'id'))
                            ->empty('Не выбрано')
                            ->help('Выберите меню для отображения')
                            ->hr(),

                        Group::make([
                            Select::make()
                                ->name('section.translation.settings.classes.menu.'.BreakpointType::XXL->value)
                                ->title(BreakpointType::XXL->optionsTitle('Отступ меню от заголовка в px'))
                                ->empty('По умолчанию')
                                ->options(config('various-content.menu.margin_top.xxl'))->hr(),
                            Select::make()
                                ->name('section.translation.settings.classes.menu.'.BreakpointType::SM->value)
                                ->title(BreakpointType::SM->optionsTitle('Отступ меню от заголовка в px'))
                                ->empty('По умолчанию')
                                ->options(config('various-content.menu.margin_top.sm'))->hr(),
                            Select::make()
                                ->name('section.translation.settings.classes.menu.'.BreakpointType::XS->value)
                                ->title(BreakpointType::XS->optionsTitle('Отступ меню от заголовка в px'))
                                ->empty('По умолчанию')
                                ->options(config('various-content.menu.margin_top.xs'))->hr()
                        ])->widthColumns('repeat(3, 1fr)'),

                        Group::make([
                            Upload::make('section.translation.attachments')
                                ->groups(PageSectionBuilderTranslation::pictureGroup(BreakpointEnum::XS))
                                ->title(PageSectionBuilderTranslation::picturesTitleByBreakpoint(BreakpointEnum::XS))
                                ->maxFiles(1)->hr(),

                            Upload::make('section.translation.attachments')
                                ->groups(PageSectionBuilderTranslation::pictureGroup(BreakpointEnum::XXL))
                                ->title(PageSectionBuilderTranslation::picturesTitleByBreakpoint(BreakpointEnum::XXL))
                                ->maxFiles(1)->hr(),

                            Upload::make('section.translation.attachments')
                                ->groups(PageSectionBuilderTranslation::pictureGroup(BreakpointEnum::LG))
                                ->title(PageSectionBuilderTranslation::picturesTitleByBreakpoint(BreakpointEnum::LG))
                                ->maxFiles(1)->hr(),
                        ])->alignCenter(),

                        Group::make([
                            Input::make("section.translation.data.{$slug}.button_caption")
                                ->title(__('Текст кнопки')),

                            Input::make("section.translation.data.{$slug}.button_link")
                                ->title(__('Ссылка кнопки')),
                        ])->alignCenter(),

                        Button::make(__('Save'))
                            ->type(Color::BASIC)
                            ->icon('bs.check-circle')
                            ->method('save')
                    ];
                }
            }
        ];
    }

    public function savePlatform(Request $request, PageSectionBuilder $sectionBuilder): bool
    {
        $sectionData = $request->collect('section');
        $dataForSave = $this->modelSaver->prepareData($sectionData, ['menu_types'], ['attachments']);
        if (isset($dataForSave['main']['sync']['menu_types'])) {
            $dataForSave['main']['sync']['menu_types'] = collect($dataForSave['main']['sync']['menu_types'])
                ->filter()
                ->mapWithKeys(static fn ($menuType, $key) => [
                    $menuType => ['position' => $key]
                ])
                ->toArray();
        }
        $syncClosure = $this->modelSaver->makeSyncClosure();
        $this->modelSaver->saveFromPlatform($sectionBuilder, $dataForSave, $syncClosure);

        return true;
    }

    public function useFullSectionSave(): bool
    {
        return true;
    }

    private function prepareMenu(NestedsetCollection $menuItems): SupportCollection
    {
        return $menuItems->map(static function (Menu $menu) {
            if ($menu->translation_or_default === null || $menu->url === null) {
                return null;
            }

            return (object) [
                'title' => $menu->translation_or_default->title,
                'url' => $menu->url,
                'target_blank' => $menu->target_blank ? '_blank' : '_self'
            ];
        })->filter();
    }
}
