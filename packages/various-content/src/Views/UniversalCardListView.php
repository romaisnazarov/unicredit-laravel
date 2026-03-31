<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Facades\Layout;
use Tech\MainKernel\Platform\Fields\EditorBlock\BlockMapperRegistry;
use Tech\MainKernel\Platform\Fields\EditorJs;
use Tech\MainKernel\Platform\Fields\Tools\AnchorTool;
use Tech\MainKernel\Platform\Fields\Tools\CustomTableTool;
use Tech\MainKernel\Platform\Fields\Tools\DelimiterTool;
use Tech\MainKernel\Platform\Fields\Tools\HeaderTool;
use Tech\MainKernel\Platform\Fields\Tools\InlineDocumentTool;
use Tech\MainKernel\Platform\Fields\Tools\ListTool;
use Tech\MainKernel\Platform\Fields\Tools\ResponsiveGalleryTool;
use Tech\MainKernel\Platform\Fields\Tools\ResponsiveImageTool;
use Tech\MainKernel\Platform\Fields\Tools\StrikethroughTool;
use Tech\MainKernel\Platform\Fields\Tools\SubscriptTool;
use Tech\MainKernel\Platform\Fields\Tools\SuperscriptTool;
use Tech\MainKernel\Platform\Fields\Tools\TooltipTool;
use Tech\MainKernel\Platform\Fields\Tools\UnderlineTool;
use Tech\MainKernel\Platform\Fields\Tools\VideoPosterTool;
use Tech\MainKernel\Services\FileService;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Various\Content\Enums\Universal\UniversalCardTemplate;
use Tech\Various\Content\Platform\Layouts\HeadStyleLayout;
use Tech\Various\Content\Platform\Layouts\UniversalCardCategoryTab;
use Tech\Various\Content\Repositories\UniversalCards\PageSectionBuilderCardCategoryRepository;
use Tech\Various\Content\Repositories\UniversalCards\UniversalCardCategoryRepository;
use Tech\Various\Content\Services\Editor\EditorService;
use Tech\Various\Content\Services\ShortCodes\ShortCodeService;
use Tech\Various\Content\Services\UniversalCards\UniversalCardService;
use Tech\Various\Content\Views\Settings\UniversalListSettings;
use JsonException;

class UniversalCardListView extends AbstractView
{
    public function __construct(
        protected UniversalCardCategoryRepository          $cardCategoryRepository,
        protected UniversalCardService                     $universalCardService,
        protected PageSectionBuilderCardCategoryRepository $sectionBuilderCardCategoryRepository,
        private readonly EditorService                     $editorService,
        protected BlockMapperRegistry                      $blockMapperRegistry,
        protected FileService                              $fileService,
        private readonly ShortCodeService $shortCodeService,
    ) {
    }

    public static function name(): string
    {
        return 'Универсальные карточки';
    }

    public static function slug(): string
    {
        return 'universal-list';
    }

    public function view(Request $request): void
    {
        $section = $this->pageSectionBuilder;
        /** @var SectionSettings|null $settings */
        $settings = $section->translation_or_default?->settings;
        $cards = $this->universalCardService->withCache()->getBySectionBuilderId($section->getKey());

        $this->universalCardService->replaceShortCodes($cards);

        if ($settings === null || $cards?->isEmpty()) {
            $this->fail();
        }

        if (array_key_exists('content', (array)$section->translation_or_default?->data)) {
            $contentData = $section->translation_or_default?->data['content'];
            if ($contentData) {
                $contentData = $this->shortCodeService->replaceShortCodes($contentData);
            }
        }

        try {
            if (!empty($contentData)) {
                $contentData = json_decode($contentData, true, 512, JSON_THROW_ON_ERROR);
            }
        } catch (JsonException $jsonException) {
            $this->fail();
        }

        if ($section->translation_or_default?->description) {
            $section->translation_or_default->description = $this->shortCodeService->replaceShortCodes($section->translation_or_default->description);
        }

        $this->data = [
            'title' => $section->translation_or_default?->title,
            'description' => $section->translation_or_default?->description,
            'settings' => new UniversalListSettings($settings),
            'cards' => $cards,
            'content' => $contentData['blocks'] ?? null,
            'id' => $section->id
        ];

        $this->template = isset($section->template) ?
            UniversalCardTemplate::tryFrom($section->template)?->template() :
            UniversalCardTemplate::MAIN->template();
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        $categoryId = $this->sectionBuilderCardCategoryRepository
            ->getBySectionId($sectionBuilder->getKey())
            ?->first()
            ?->category_card_id;

        return [
            'Описание' => new class (
                $this->blockMapperRegistry,
                $this->fileService,
                $this->editorService
            ) extends Rows {
                public function __construct(
                    protected BlockMapperRegistry  $blockMapperRegistry,
                    protected FileService          $fileService,
                    private readonly EditorService $editorService
                ) {
                }

                protected function fields(): iterable
                {
                    return [
                        EditorJs::make('section.translation.data.content')
                            ->title(__('Описание'))
                            ->tools([
                                new HeaderTool(),
                                new ResponsiveGalleryTool([
                                    'groupOptions' => $this->editorService->breakpoints()
                                ]),
                                new ResponsiveImageTool([
                                    'groupOptions' => $this->editorService->breakpoints()
                                ]),
                                new VideoPosterTool(),
                                new ListTool(),
                                new DelimiterTool(),
                                new InlineDocumentTool(),
                                new CustomTableTool(),
                                new UnderlineTool(),
                                new StrikethroughTool(),
                                new SubscriptTool(),
                                new SuperscriptTool(),
                                new AnchorTool(),
                                new TooltipTool(),
                            ])
                            ->value(
                                fn (string|array $item) => is_string($item)
                                    ? $this->editorService->prepareFilesForEditor($item)
                                    : $this->editorService->prepareFilesForEditor($item['content'])
                            ),
                    ];
                }
            },
            'Шаблон' => Layout::rows([
                Select::make('section.template')
                    ->title('Шаблон вывода')
                    ->fromEnum(UniversalCardTemplate::class, 'name'),
            ]),
            'Категория карточки' => new UniversalCardCategoryTab($this->cardCategoryRepository, $categoryId),
            'Общая стилизация заглавной части секции' => new HeadStyleLayout(),
        ];
    }

    public function savePlatform(Request $request, PageSectionBuilder $sectionBuilder): bool
    {
        //todo: need refactor
        parent::savePlatform($request, $sectionBuilder);
        $this->universalCardService->syncBySectionBuilderId($sectionBuilder->getKey(), [
            $request->get('category')
        ]);

        return true;
    }

    public function useFullSectionSave(): bool
    {
        return true;
    }
}
