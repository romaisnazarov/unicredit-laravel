<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use JsonException;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Layout;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout as LayoutFacade;
use Override;
use Str;
use Tech\MainKernel\Enums\BreakpointEnum;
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
use Tech\Various\Content\Enums\NoteTemplate;
use Tech\Various\Content\Models\Information\InformationItemTranslation;
use Tech\Various\Content\Platform\Layouts\SectionStyleLayout;
use Tech\Various\Content\Services\Editor\EditorService;
use Tech\Various\Content\Views\Dto\NoteDto;
use Tech\Various\Content\Views\Settings\NoteSettings;

final class NoteType extends AbstractType
{
    public function __construct(
        private readonly EditorService $editorService
    ) {
    }

    #[Override] public function getPlatformLayout(): Layout|array|null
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
            'Контент' => LayoutFacade::rows([
                Upload::make('item.translation.attachments')
                    ->groups(InformationItemTranslation::pictureGroup(BreakpointEnum::XXL))
                    ->title(__('Иконка'))
                    ->maxFiles(1),

                EditorJs::make('item.translation.content')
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
            ]),
            'Шаблон' => LayoutFacade::rows([
                Select::make('item.translation.data.template')
                    ->title('Шаблон вывода')
                    ->empty('По умолчанию')
                    ->fromEnum(NoteTemplate::class, 'name')
            ]),
            'Общая стилизация секции' => new SectionStyleLayout('item'),
        ];
    }

    #[Override] public function previewContentPlatform(): string
    {
        $data = $this->item
            ?->getAttribute('tod')
            ?->getAttribute('data');

        return isset($data['title']) ? Str::limit($data['title'], 50) : '';
    }

    #[Override] public function getView(): ViewTypeDto
    {
        if ($this->item?->getAttribute('tod') === null) {
            $this->fail();
        }

        $tod = $this->item->tod;
        $content = $tod->content ?? [];

        if (!empty($content)) {
            try {
                //todo: check content type
                $content = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
            } catch (JsonException) {
                $this->fail();
            }
            $blocks = &$content['blocks'];
            $this->editorService->prepareFilesForSection($blocks);
        }

        $blocks = data_get($content, 'blocks', []);
        $this->editorService->prepareFilesForSection($blocks);

        $noteData = new NoteDto(
            title: $tod->data['title'],
            notes: $tod->data['note'] ?? [],
            content: $content,
            picture: $tod->picture(),
            settings: new NoteSettings($tod->settings)
        );

        return new ViewTypeDto(
            isset($tod->data['template']) ? NoteTemplate::tryFrom($tod->data['template'])?->template() : NoteTemplate::MAIN->template(),
            [
                'dto' => $noteData
            ],
        );
    }
}
