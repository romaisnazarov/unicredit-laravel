<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use Orchid\Screen\Fields\Input;
use Orchid\Screen\Layout;
use Tech\Icons\Models\Icon;
use Tech\Icons\Orchid\Screens\Fields\IconSelect;
use Tech\MainKernel\Enums\Language;
use Str;
use Tech\MainKernel\Platform\Fields\EditorJs;
use Tech\MainKernel\Platform\Fields\Tools\AnchorTool;
use Tech\MainKernel\Platform\Fields\Tools\HeaderTool;
use Tech\MainKernel\Platform\Fields\Tools\ListTool;
use Tech\MainKernel\Platform\Fields\Tools\StrikethroughTool;
use Tech\MainKernel\Platform\Fields\Tools\SubscriptTool;
use Tech\MainKernel\Platform\Fields\Tools\SuperscriptTool;
use Tech\MainKernel\Platform\Fields\Tools\TooltipTool;
use Tech\MainKernel\Platform\Fields\Tools\UnderlineTool;

class IconTitleTextType extends AbstractType
{
    public function getPlatformLayout(): ?Layout
    {
        return \Orchid\Support\Facades\Layout::split(array_map(static fn (Language $lang) => \Orchid\Support\Facades\Layout::rows([
            Input::make('item.translations_group.'.$lang->value.'.data.textTitle')
                ->type('text')
                ->max(255)
                ->required()
                ->title(__('Заголовок')),
            IconSelect::make('item.translations_group.'.$lang->value.'.data.icon')
                ->fromModel(Icon::class, 'name', 'slug')
                ->empty('Не выбрана')
                ->required()
                ->title('Иконка'),
            EditorJs::make('item.translations_group.'.$lang->value.'.data.content')
                ->title('Редактор текста')
                ->tools([
                    new HeaderTool(),
                    new ListTool(),
                    new UnderlineTool(),
                    new StrikethroughTool(),
                    new SubscriptTool(),
                    new SuperscriptTool(),
                    new AnchorTool(),
                    new TooltipTool(),
                ]),
        ]), Language::cases()));
    }

    public function previewContentPlatform(): string
    {
        $data = $this->item
            ?->getAttribute('tod')
            ?->getAttribute('data');

        return isset($data['textTitle']) ? Str::limit(strip_tags($data['textTitle']), 50) : '';
    }

    public function getView(): ViewTypeDto
    {
        $data = $this->item?->tod?->data;

        if ($data === null) {
            $this->fail();
        }

        if (isset($data['text'])) {
            $data['lines'] = $this->splitTextByLineBreak($data['text']);
        }

        if (isset($data['content'])) {
            $content = json_decode(
                $data['content'],
                true,
                512,
                JSON_THROW_ON_ERROR
            );
            $blocks = data_get($content, 'blocks', []);
            $data['content'] = $blocks;
        }

        return new ViewTypeDto(
            'various-content::chunks.information.types.icon-title-text',
            $data
        );
    }

    private function splitTextByLineBreak(string $text): array
    {
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $lines = array_filter(
            explode("\n", $text),
            static fn ($line) => mb_trim($line) !== ''
        );

        return empty($lines) ? [$text] : array_values($lines);
    }
}
