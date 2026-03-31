<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use Illuminate\Support\Str;
use JsonException;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layout;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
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
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Various\Content\Platform\Layouts\SectionStyleLayout;
use Tech\Various\Content\Services\Editor\EditorService;
use Tech\Various\Content\Views\Dto\EditorDto;

final class EditorType extends AbstractType
{
    private int $limit = 8;
    public function __construct(
        protected BlockMapperRegistry  $blockMapperRegistry,
        protected FileService          $fileService,
        private readonly EditorService $editorService
    ) {
    }

    public function getPlatformLayout(): Layout|array|null
    {
        return [
            'Общие данные' => new class () extends Rows {
                protected function fields(): iterable
                {
                    return [
                        Input::make('item.translation.locale')
                            ->title(__('Locale'))
                            ->value(app()->getLocale())
                            ->readonly(),

                        Input::make('item.translation.data.title')
                            ->type('text')
                            ->max(255)
                            ->title(__('Заголовок'))
                            ->required(),

                        Switcher::make('item.translation.settings.is_hidden')
                            ->sendTrueOrFalse()
                            ->title(__('Скрыть заголовок?'))
                            ->value(false),

                        TextArea::make('item.translation.data.description')
                            ->rows(8)
                            ->title(__('Описание')),

                        Button::make(__('Save'))
                            ->type(Color::BASIC)
                            ->icon('bs.check-circle')
                            ->method('save')
                    ];
                }
            },
            'Контент' => new class (
                $this->editorService
            ) extends Rows {
                public function __construct(
                    private readonly EditorService $editorService
                ) {
                }

                protected function fields(): iterable
                {
                    return [
                        EditorJs::make('item.translation.data.content')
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
                        Button::make(__('Save'))
                            ->icon('bs.check-circle')
                            ->type(Color::BASIC)
                            ->method('saveEditor'),
                    ];
                }
            },
            'Общая стилизация секции' => new SectionStyleLayout('item')
        ];
    }

    public function previewContentPlatform(): string
    {
        $data = $this->item
            ?->getAttribute('tod')
            ?->getAttribute('data');

        return isset($data['title']) ? Str::limit($data['title'], 50) : '';
    }

    public function getView(): ViewTypeDto
    {
        $tod = $this->item->tod;

        if ($tod === null) {
            $this->fail();
        }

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
        $files = $this->blockMapperRegistry->extractIds($blocks);

        if (!empty($files)) {
            $this->blockMapperRegistry->replaceIdsWithHashes($blocks, $this->fileService->getFilesHashMapById($files));
        }

        $this->editorService->prepareFilesForSection($blocks);

        return new ViewTypeDto('various-content::chunks.information.types.editor', [
            'dto' => new EditorDto(
                title: $tod->data['title'],
                settings: $settings,
                content: $editorContent['blocks'] ?? [],
                id: $this->item->id
            )
        ]);
    }
}
