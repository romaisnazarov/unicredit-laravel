<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use JsonException;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\MainKernel\Platform\Fields\EditorBlock\BlockMapperRegistry;
use Tech\MainKernel\Platform\Fields\EditorJs;
use Tech\MainKernel\Platform\Fields\Tools\AnchorTool;
use Tech\MainKernel\Platform\Fields\Tools\CustomTableTool;
use Tech\MainKernel\Platform\Fields\Tools\DelimiterTool;
use Tech\MainKernel\Platform\Fields\Tools\EmbedTool;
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
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilderTranslation;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Various\Content\Enums\NoteTemplate;
use Tech\Various\Content\Services\Editor\EditorService;
use Tech\Various\Content\Services\Platform\ModelSaver;
use Tech\Various\Content\Services\ShortCodes\ShortCodeService;
use Tech\Various\Content\Views\Dto\NoteDto;
use Tech\Various\Content\Views\Settings\NoteSettings;
use Throwable;

class NoteView extends AbstractView
{
    public function __construct(
        private readonly EditorService $editorService,
        private readonly ModelSaver $modelSaver,
        private readonly BlockMapperRegistry $blockMapperRegistry,
        private readonly FileService $fileService,
        private readonly ShortCodeService $shortCodeService,
    ) {
    }

    public static function name(): string
    {
        return 'Внимание';
    }

    public static function slug(): string
    {
        return 'note';
    }

    public function view(Request $request): void
    {
        if ($this->pageSectionBuilder->translation_or_default === null) {
            $this->fail();
        }
        $section = $this->pageSectionBuilder;
        $tod = $section->translation_or_default;
        $content = $tod->data['content'] ?? [];
        if (!empty($tod->data['editor']['content'] ?? null)) {
            try {
                $content = json_decode($tod->data['editor']['content'], true, 512, JSON_THROW_ON_ERROR);
            } catch (JsonException) {
                $this->fail();
            }
            $blocks = &$content['blocks'];
            $this->editorService->prepareFilesForSection($blocks);
            foreach ($blocks as &$block) {
                if (array_key_exists('text', $block['data'])) {
                    $block['data']['text'] = $this->shortCodeService->replaceShortCodes($block['data']['text']);
                } else {
                    $items = [];
                    foreach ($block['data']['items'] as $item) {
                        $items[] = [
                            'content' => $this->shortCodeService->replaceShortCodes($item['content']),
                            'meta' => $item['meta'],
                            'items' => $item['items'],
                        ];
                    }
                    $block['data']['items'] = $items;
                }
            }
        } else {
            foreach ($content as &$item) {
                if (array_key_exists('text', $item) && $item['text']) {
                    $item['text'] = $this->shortCodeService->replaceShortCodes($item['text']);
                }
            }
        }

        $this->setDto(new NoteDto(
            title: $tod->title,
            notes: $tod->data['note'] ?? [],
            content: $content,
            picture: $tod->picture(),
            settings: new NoteSettings($tod->settings),
            id: $section->id,
        ));

        $this->template = isset($section->template) ? NoteTemplate::tryFrom($section->template)?->template() : NoteTemplate::MAIN->template();
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [
            'Шаблон' => new class () extends Rows {
                protected function fields(): iterable
                {
                    return [
                        Select::make('section.template')
                            ->title('Шаблон вывода')
                            ->fromEnum(NoteTemplate::class, 'name'),
                    ];
                }
            },
            'Контент' => new class ($this->editorService) extends Rows {
                public function __construct(
                    private readonly EditorService $editorService,
                ) {
                }

                protected function fields(): iterable
                {
                    return [
                        Matrix::make('section.translation.data.content')
                            ->title('Основной контент')
                            ->columns([
                                'Текст' => 'text',
                                'Тип' => 'type',
                                'Линия снизу' => 'divider',
                                'Доп. css класс' => 'class',
                            ])->fields([
                                'text' => TextArea::make()->style('min-height: 200px'),
                                'type' => Select::make()->options([
                                    'text' => 'текст',
                                    'subtitle' => 'подзаголовок',
                                    'tags' => 'теги',
                                    'list_item' => 'элемент списка',
                                ]),
                                'divider' => CheckBox::make()->sendTrueOrFalse(),
                                'class' => Input::make()
                            ])->help('Если выбраны теги - перечислите их через запятую'),

                        Upload::make('section.translation.attachments')
                            ->groups(PageSectionBuilderTranslation::pictureGroup(BreakpointEnum::XXL))
                            ->title(__('Иконка'))
                            ->maxFiles(1),

                        EditorJs::make('section.translation.data.editor.content')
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
                                new UnorderedListTool()
                            ])
                            ->value(
                                fn (string|array $item) => is_string($item)
                                    ? $this->editorService->prepareFilesForEditor($item)
                                    : $this->editorService->prepareFilesForEditor($item['content'])
                            ),

                        Button::make(__('Save'))
                            ->type(Color::BASIC)
                            ->icon('bs.check-circle')
                            ->method('save')
                    ];
                }
            },
        ];
    }

    /**
     * @throws Throwable
     */
    public function savePlatform(Request $request, PageSectionBuilder $sectionBuilder): bool
    {
        $editorContent = json_decode(
            $request->collect('section.translation.data.editor')->get('content', '{}'),
            true,
            512,
            JSON_THROW_ON_ERROR
        );
        if (empty($editorContent)) {
            return $this->saveSectionData($request, $sectionBuilder, null, []);
        }

        $blocks = &$editorContent['blocks'];

        $files = $this->blockMapperRegistry->extractIds($blocks);

        if (!empty($files)) {
            $this->blockMapperRegistry->replaceIdsWithHashes($blocks, $this->fileService->getFilesHashMapById($files));
        }

        return $this->saveSectionData($request, $sectionBuilder, $editorContent, $files);
    }

    private function saveSectionData($request, $sectionBuilder, $editorContent, $files): bool
    {
        $sectionData = $request->collect('section');
        $dataForSave = $this->modelSaver->prepareData($sectionData, [], ['attachments']);
        if (!empty($editorContent['blocks'])) {
            $dataForSave['translation']['sync']['attachments'] = [...$dataForSave['translation']['sync']['attachments'],...$files];
            $dataForSave['translation']['fill']['data']['editor']['content'] = json_encode($editorContent, JSON_THROW_ON_ERROR);
        } else {
            $dataForSave['translation']['fill']['data']['editor']['content'] = null;
        }

        $syncClosure = $this->modelSaver->makeSyncClosure();
        $this->modelSaver->saveFromPlatform($sectionBuilder, $dataForSave, $syncClosure);

        return true;
    }

    public function useFullSectionSave(): bool
    {
        return true;
    }
}
