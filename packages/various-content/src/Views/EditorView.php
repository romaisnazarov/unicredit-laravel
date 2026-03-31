<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use JsonException;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Facades\Layout;
use Override;
use Tech\MainKernel\Platform\Fields\EditorBlock\BlockMapperRegistry;
use Tech\MainKernel\Platform\Fields\EditorJs;
use Tech\MainKernel\Platform\Fields\Tools\AnchorTool;
use Tech\MainKernel\Platform\Fields\Tools\CustomTableTool;
use Tech\MainKernel\Platform\Fields\Tools\DelimiterTool;
use Tech\MainKernel\Platform\Fields\Tools\EmbedRutubeTool;
use Tech\MainKernel\Platform\Fields\Tools\EmbedTool;
use Tech\MainKernel\Platform\Fields\Tools\EmbedVkTool;
use Tech\MainKernel\Platform\Fields\Tools\HeaderTool;
use Tech\MainKernel\Platform\Fields\Tools\InlineCodeTool;
use Tech\MainKernel\Platform\Fields\Tools\InlineDocumentTool;
use Tech\MainKernel\Platform\Fields\Tools\ListTool;
use Tech\MainKernel\Platform\Fields\Tools\MarkerTool;
use Tech\MainKernel\Platform\Fields\Tools\NumberedListTool;
use Tech\MainKernel\Platform\Fields\Tools\QuoteTool;
use Tech\MainKernel\Platform\Fields\Tools\ResponsiveGalleryTool;
use Tech\MainKernel\Platform\Fields\Tools\ResponsiveImageTool;
use Tech\MainKernel\Platform\Fields\Tools\StrikethroughTool;
use Tech\MainKernel\Platform\Fields\Tools\SubscriptTool;
use Tech\MainKernel\Platform\Fields\Tools\SuperscriptTool;
use Tech\MainKernel\Platform\Fields\Tools\TooltipTool;
use Tech\MainKernel\Platform\Fields\Tools\UnderlineTool;
use Tech\MainKernel\Platform\Fields\Tools\UnorderedListTool;
use Tech\MainKernel\Platform\Fields\Tools\VideoPosterTool;
use Tech\MainKernel\Platform\Fields\Tools\WarningTool;
use Tech\MainKernel\Services\FileService;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Various\Content\Enums\Editor\EditorTemplate;
use Tech\Various\Content\Services\Editor\EditorService;
use Tech\Various\Content\Services\ShortCodes\ShortCodeService;
use Tech\Various\Content\Services\Platform\ModelSaver;
use Tech\Various\Content\Views\Dto\EditorDto;
use Throwable;

class EditorView extends AbstractView
{
    public function __construct(
        protected BlockMapperRegistry     $blockMapperRegistry,
        protected FileService             $fileService,
        private readonly EditorService    $editorService,
        private readonly ShortCodeService $shortCodeService,
    ) {
    }

    public static function name(): string
    {
        return 'Визуальный редактор текста';
    }

    public static function slug(): string
    {
        return 'editor';
    }

    public function view(Request $request): void
    {
        $section = $this->pageSectionBuilder;

        if ($this->pageSectionBuilder->translation_or_default === null) {
            $this->fail();
        }

        $tod = $this->pageSectionBuilder->translation_or_default;
        /**
         * @var SectionSettings $settings
         * */
        $settings = $tod->settings;

        try {
            $editorContent = json_decode($tod->data['content'], true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            $this->fail();
        }

        $blocks = &$editorContent['blocks'];
        $this->editorService->prepareFilesForSection($blocks);
        foreach ($blocks as &$block) {
            if (array_key_exists('text', $block['data'])) {
                $block['data']['text'] = $this->shortCodeService->replaceShortCodes($block['data']['text']);
            }
        }

        $this->setDto(new EditorDto(
            title: $tod->title,
            settings: $settings,
            content: $editorContent['blocks'] ?? [],
            button_caption: $tod->data['button_caption'] ?? '',
            button_link: $tod->data['button_link'] ?? '',
            id: $section->id
        ));

        $this->template = isset($section->template) ?
            EditorTemplate::tryFrom($section->template)?->template() :
            EditorTemplate::MAIN->template();
    }

    public function useFullSectionSave(): bool
    {
        return true;
    }

    /**
     * @throws Throwable
     */
    #[Override]
    public function savePlatform(Request $request, PageSectionBuilder $sectionBuilder): bool
    {
        $editorContent = json_decode(
            $request->collect('section.translation.data')->get('content', '{}'),
            true,
            512,
            JSON_THROW_ON_ERROR
        );
        if (empty($editorContent)) {
            return $this->saveSectionData($request, $sectionBuilder, $editorContent, []);
        }

        $blocks = &$editorContent['blocks'];

        $files = $this->blockMapperRegistry->extractIds($blocks);

        if (!empty($files)) {
            $this->blockMapperRegistry->replaceIdsWithHashes($blocks, $this->fileService->getFilesHashMapById($files));
        }

        return $this->saveSectionData($request, $sectionBuilder, $editorContent, $files);
    }

    /**
     * @throws Throwable
     */
    protected function saveSectionData(Request $request, PageSectionBuilder $sectionBuilder, array $editorContent, array $files): bool
    {
        $modelSaver = app(ModelSaver::class);
        $data = $request->collect('section');
        $dataForSave = $modelSaver->prepareData($data);
        $dataForSave['translation']['sync']['attachments'] = $files;
        $dataForSave['translation']['fill']['data']['content'] = json_encode($editorContent, JSON_THROW_ON_ERROR);
        $syncClosure = $modelSaver->makeSyncClosure();
        $modelSaver->saveFromPlatform($sectionBuilder, $dataForSave, $syncClosure);

        return true;
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [
            'Шаблон' => Layout::rows([
                Select::make('section.template')
                    ->title('Шаблон вывода')
                    ->fromEnum(EditorTemplate::class, 'name'),
            ]),
            'Контент' => new class (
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
                            ->title('Редактор текста')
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
                                new InlineCodeTool(),
                                new MarkerTool(),
                                new EmbedTool(),
                                new QuoteTool(),
                                new WarningTool(),
                                new InlineDocumentTool(),
                                new CustomTableTool(),
                                new UnderlineTool(),
                                new StrikethroughTool(),
                                new SubscriptTool(),
                                new SuperscriptTool(),
                                new AnchorTool(),
                                new TooltipTool(),
                                new NumberedListTool(),
                                new UnorderedListTool(),
                                new EmbedRutubeTool(),
                                new EmbedVkTool(),
                            ])
                            ->value(
                                fn (string|array $item) => is_string($item)
                                    ? $this->editorService->prepareFilesForEditor($item)
                                    : $this->editorService->prepareFilesForEditor($item['content'])
                            ),

                        //todo: можно будет заменить на компонент editorjs: создать и продумать отступы у кнопки
                        Input::make('section.translation.data.button_caption')
                            ->title('Текст кнопки'),

                        Input::make('section.translation.data.button_link')
                            ->title('Ссылка кнопки'),
                    ];
                }
            }
        ];
    }
}
