<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Various\Content\Services\Platform\ModelSaver;
use Tech\Various\Content\Services\ShortCodes\ShortCodeService;

final class ListView extends AbstractView
{
    public function __construct(
        private readonly ModelSaver $modelSaver,
        private readonly ShortCodeService $shortCodeService,
    ) {
    }

    public static function name(): string
    {
        return 'Список';
    }

    public static function slug(): string
    {
        return 'list';
    }

    public function view(Request $request): void
    {
        $section = $this->pageSectionBuilder;

        if ($section->translation_or_default === null || empty($section->translation_or_default->data['list'])) {
            $this->fail();
        }

        $list = array_filter(
            $section->translation_or_default->data['list'],
            static fn (?array $listItem) => $listItem !== null && !empty($listItem['text'])
        );

        foreach ($list as &$item) {
            $item['text'] = $item['text'] ? $this->shortCodeService->replaceShortCodes($item['text']) : $item['text'];
        }

        if (empty($list)) {
            $this->fail();
        }

        $this->data = [
            'list' => $list,
            'settings' => $section->translation_or_default?->settings,
            'id' => $section->id
        ];

        $this->template = 'various-content::components.list.base';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [
            'Список' => new class () extends Rows {
                protected function fields(): iterable
                {
                    return [
                        Matrix::make('section.translation.data.list')
                            ->title('Список')
                            ->columns([
                                'Текст' => 'text'
                            ])
                            ->fields([
                                'text' => TextArea::make()->style('min-height: 320px; min-width: 100%;'),
                            ]),

                        Button::make(__('Save'))
                            ->type(Color::BASIC)
                            ->icon('bs.check-circle')
                            ->method('save')
                    ];
                }
            }
        ];
    }

    /**
     * @throws Throwable
     */
    public function savePlatform(Request $request, PageSectionBuilder $sectionBuilder): bool
    {
        $data = $request->collect('section');
        $dataForSave = $this->modelSaver->prepareData($data);
        $syncClosure = $this->modelSaver->makeSyncClosure();
        $this->modelSaver->saveFromPlatform($sectionBuilder, $dataForSave, $syncClosure);
        return true;
    }

    public function useFullSectionSave(): bool
    {
        return true;
    }
}
