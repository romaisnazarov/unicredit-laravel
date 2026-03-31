<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layout;
use Orchid\Screen\Layouts\Sortable;
use Orchid\Screen\Repository;
use Orchid\Screen\Sight;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout as LayoutFacade;
use Str;
use Tech\MainKernel\Enums\Language;
use Tech\MainKernel\Platform\Fields\EditorJs;
use Tech\MainKernel\Platform\Fields\Tools\AnchorTool;
use Tech\MainKernel\Platform\Fields\Tools\CustomTableTool;
use Tech\MainKernel\Platform\Fields\Tools\DelimiterTool;
use Tech\MainKernel\Platform\Fields\Tools\EmbedTool;
use Tech\MainKernel\Platform\Fields\Tools\HeaderTool;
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
use Tech\Various\Content\Models\Information\InformationItemDocument;
use Tech\Various\Content\Repositories\Documents\DocumentRepository;
use Tech\Various\Content\Repositories\Information\InformationItemDocumentRepository;
use Tech\Various\Content\Services\Documents\DocumentService;
use Tech\Various\Content\Services\Editor\EditorService;
use Tech\Various\Content\Views\Dto\AccordionDto;

class AccordionType extends AbstractType
{
    public function __construct(
        private readonly EditorService              $editorService,
        protected DocumentRepository                $documentRepository,
        protected InformationItemDocumentRepository $informationItemDocumentRepository,
        protected DocumentService                   $documentService
    ) {
    }

    public function getPlatformLayout(): ?Layout
    {
        $breakpoints = $this->editorService->breakpoints();

        $languageAccordionSections = [];
        foreach (Language::cases() as $lang) {
            $languageAccordionSections[sprintf('[%s]', $lang->publicName())] = LayoutFacade::rows([
                ...$this->getMainInfoFields($lang),
                ...$this->getEditorFields($lang, $breakpoints),
            ]);
        }

        return LayoutFacade::split([
            LayoutFacade::accordion($languageAccordionSections),
            $this->buildDocumentsAccordion(),
        ]);
    }

    private function buildDocumentsAccordion(): array
    {
        return [
            $this->getAddDocumentsSection(),
            $this->getDocumentsListSection()
        ];
    }

    private function getAddDocumentsSection(): array
    {
        return [
            __('Документы') => LayoutFacade::rows([
                Select::make('documents')
                    ->title('Документы для добавления')
                    ->options(
                        $this->documentRepository->getAll()
                            ->pluck('translation_or_default.admin_title_or_default', 'id')
                    )
                    ->multiple()
                    ->help('Список документов добавится в конец блока')
                    ->value('Не выбраны'),

                Button::make(__('Add'))
                    ->type(Color::BASIC)
                    ->icon('bs.plus-circle')
                    ->method('saveDocuments'),
            ]),
        ];
    }

    private function getDocumentsListSection(): array
    {
        return [
            __('Список документов') => $this->createDocumentsSortableLayout(),
        ];
    }

    private function getMainInfoFields(Language $lang): array
    {
        $langValue = $lang->value;

        return [
            Input::make("item.translations_group.{$langValue}.data.title")
                ->required()
                ->rows(6)
                ->title(__(sprintf('Название [%s]', $langValue))),

            TextArea::make("item.translations_group.{$langValue}.data.text")
                ->rows(6)
                ->title(__(sprintf('Текст [%s]', $langValue)))->hr(),

            Switcher::make("item.translations_group.{$langValue}.data.is_top_line")
                ->title('Добавить линию сверху')
                ->sendTrueOrFalse(),

            Switcher::make("item.translations_group.{$langValue}.data.is_raw_text")
                ->sendTrueOrFalse()
                ->title(__(sprintf('Сырой html [%s]', $langValue)))->hr(),

            Matrix::make("item.translations_group.{$langValue}.data.buttons")
                ->title('Кнопка')
                ->columns([
                    'Название' => 'name',
                    'Ссылка' => 'link',
                    'Открыть в новой вкладке' => 'target_blank',
                ])
                ->fields([
                    'name' => Input::make(),
                    'link' => Input::make(),
                    'target_blank' => CheckBox::make()
                        ->sendTrueOrFalse()
                        ->value(false),
                ])
                ->maxRows(1)->hr(),
        ];
    }

    private function getEditorFields(Language $lang, array $breakpoints): array
    {
        $langValue = $lang->value;

        return [
            EditorJs::make("item.translations_group.{$langValue}.content")
                ->title('Редактор текста')
                ->tools($this->getEditorTools($breakpoints))
                ->value(
                    fn (string|array $item) => $this->editorService->prepareFilesForEditor($item)
                ),
        ];
    }

    private function getEditorTools(array $breakpoints): array
    {
        return [
            new HeaderTool(),
            new ResponsiveGalleryTool(['groupOptions' => $breakpoints]),
            new ResponsiveImageTool(['groupOptions' => $breakpoints]),
            new VideoPosterTool(),
            new ListTool(),
            new DelimiterTool(),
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
        ];
    }

    private function createDocumentsSortableLayout(): Sortable
    {
        return new class ($this->informationItemDocumentRepository) extends Sortable {
            protected $target = 'documents';
            protected $title = 'Список документов';

            public function __construct(
                protected InformationItemDocumentRepository $informationItemDocumentRepository
            ) {
            }

            public function build(Repository $repository)
            {
                $repository->set(
                    $this->target,
                    $this->informationItemDocumentRepository->getByInformationItemId(
                        $repository->get('item')->getKey()
                    )
                );

                return parent::build($repository);
            }

            protected function columns(): iterable
            {
                return [
                    Sight::make('document.tod.title'),
                    Sight::make()->render(
                        static fn (InformationItemDocument $informationItemDocument) => Link::make('Перейти')
                            ->route('platform.systems.document.edit', ['document' => $informationItemDocument->document_id])
                    ),
                    Sight::make()->render(
                        static fn (InformationItemDocument $informationItemDocument) => Button::make('Удалить')
                            ->confirm('Вы уверены что хотите удалить?')
                            ->method('deleteInformationItemDocument', ['informationItemDocument' => $informationItemDocument->getKey()])
                    ),
                ];
            }
        };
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
        $translation = $this->item?->tod;
        $content = $translation?->content ?? [];
        $data = $translation?->data ?? [];

        $blocks = data_get($content, 'blocks', []);
        $this->editorService->prepareFilesForSection($blocks);

        $documents = $this->documentService->getByInformationItemId($this->item->getKey());

        $accordionData = new AccordionDto(
            title: $data['title'] ?? '',
            text: $data['text'] ?? '',
            isRawText: (bool)($data['is_raw_text'] ?? false),
            buttons: $data['buttons'] ?? [],
            isTopLine: (bool)($data['is_top_line'] ?? false),
            contents: $blocks,
            documents: $documents?->toArray() ?? []
        );

        return new ViewTypeDto(
            'various-content::chunks.information.types.accordion',
            ['dto' => $accordionData]
        );
    }
}
