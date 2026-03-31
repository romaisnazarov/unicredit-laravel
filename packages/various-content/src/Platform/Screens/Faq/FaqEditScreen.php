<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Faq;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Layouts\Sortable;
use Orchid\Screen\Repository;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\History\Services\Events\EventHistoryService;
use Tech\History\Services\Events\UpdateEvent;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\MainKernel\Enums\Language;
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
use Tech\MainKernel\Platform\Fields\Tools\StrikethroughTool;
use Tech\MainKernel\Platform\Fields\Tools\SubscriptTool;
use Tech\MainKernel\Platform\Fields\Tools\SuperscriptTool;
use Tech\MainKernel\Platform\Fields\Tools\TooltipTool;
use Tech\MainKernel\Platform\Fields\Tools\UnderlineTool;
use Tech\MainKernel\Platform\Fields\Tools\UnorderedListTool;
use Tech\MainKernel\Platform\Fields\Tools\VideoPosterTool;
use Tech\MainKernel\Platform\Fields\Tools\WarningTool;
use Tech\Various\Content\Models\Faq\Faq;
use Tech\Various\Content\Models\Faq\FaqDocument;
use Tech\Various\Content\Models\Faq\FaqTranslation;
use Tech\Various\Content\Repositories\Documents\DocumentRepository;
use Tech\Various\Content\Repositories\Faq\FaqDocumentRepository;
use Tech\Various\Content\Repositories\Faq\FaqRepository;

class FaqEditScreen extends Screen
{
    public ?Faq $item = null;

    public function __construct(
        protected FaqRepository          $repository,
        protected FaqDocumentRepository  $faqDocumentRepository,
        protected DocumentRepository     $documentRepository,
    ) {
    }

    public function query(Faq $faq): iterable
    {
        $faq->load([
            'translations' => static fn ($query) => $query->with(['attachments']),
        ]);

        $faq->setAttribute('translations_group', $faq->translations->keyBy('locale'));

        return [
            'item' => $faq,
            'documents' => $faq->exists ? $this->faqDocumentRepository->getByFaqId($faq->getKey()) : null,
        ];
    }

    public function name(): string
    {
        return $this->item?->exists ? 'Редактирование' : 'Создание';
    }

    public function commandBar(): iterable
    {
        return [
            Button::make(__('Save'))
                ->type(Color::SUCCESS)
                ->icon('bs.check-circle')
                ->method('save')
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        $languageAccordionSections = [];
        foreach (Language::cases() as $lang) {
            $languageAccordionSections[sprintf('[%s]', $lang->publicName())] = Layout::rows([
                Input::make('item.translations_group.'.$lang->value.'.title')
                    ->title(__(sprintf('Заголовок [%s]', $lang->value)))
                    ->required()->hr(),

                Group::make([
                    Upload::make('item.translations_group.'.$lang->value.'.attachments')
                        ->groups(FaqTranslation::pictureGroup(BreakpointEnum::XXL))
                        ->title(FaqTranslation::picturesTitleByBreakpoint(BreakpointEnum::XXL))
                        ->maxFileSize(1)
                        ->maxFiles(1),

                    Upload::make('item.translations_group.'.$lang->value.'.attachments')
                        ->groups(FaqTranslation::pictureGroup(BreakpointEnum::LG))
                        ->title(FaqTranslation::picturesTitleByBreakpoint(BreakpointEnum::LG))
                        ->maxFileSize(1)
                        ->maxFiles(1),

                    Upload::make('item.translations_group.'.$lang->value.'.attachments')
                        ->groups(FaqTranslation::pictureGroup(BreakpointEnum::XS))
                        ->title(FaqTranslation::picturesTitleByBreakpoint(BreakpointEnum::XS))
                        ->maxFileSize(1)
                        ->maxFiles(1),
                ])->alignCenter(),

                EditorJs::make('item.translations_group.'.$lang->value.'.content')
                    ->title('Редактор текста')
                    ->tools([
                        new HeaderTool(),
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
            ]);
        }

        return [
            Layout::rows([
                Switcher::make('item.active')
                    ->title('Активность')
                    ->sendTrueOrFalse(),
            ]),
            Layout::split([
                Layout::accordion($languageAccordionSections),
                $this->buildDocumentsAccordion()
            ]),
        ];
    }

    private function buildDocumentsAccordion(): array
    {
        return [
            $this->getAddDocumentsSection(),
            $this->getDocumentsListSection()
        ];
    }

    private function getDocumentsListSection(): array
    {
        return [
            __('Список документов') => $this->createDocumentsSortableLayout(),
        ];
    }

    private function getAddDocumentsSection(): array
    {
        return [
            __('Документы') => Layout::rows([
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

    private function createDocumentsSortableLayout(): Sortable
    {
        return new class ($this->faqDocumentRepository) extends Sortable {
            protected $target = 'documents';
            protected $title = 'Список документов';

            public function __construct(
                protected FaqDocumentRepository $faqDocumentRepository
            ) {
            }

            public function build(Repository $repository)
            {
                $repository->set(
                    $this->target,
                    $this->faqDocumentRepository->getByFaqId(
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
                        static fn (FaqDocument $faqDocument) => Link::make('Перейти')
                            ->route('platform.systems.document.edit', ['document' => $faqDocument->document_id])
                    ),
                    Sight::make()->render(
                        static fn (FaqDocument $faqDocument) => Button::make('Удалить')
                            ->confirm('Вы уверены что хотите удалить?')
                            ->method('deleteFaqDocument', ['faqDocument' => $faqDocument->getKey()])
                    ),
                ];
            }
        };
    }

    public function save(Request $request, Faq $faq): ?RedirectResponse
    {
        $itemData = $request->collect('item')->except(['translations', 'translations_group'])->toArray();
        $translationsMapData = $request->collect('item.translations_group')->toArray();

        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->repository,
                $faq->getKey(),
                $request->user()->id
            ),
            function () use ($faq, $itemData, $translationsMapData) {
                $this->repository->saveFromPlatform($faq, $itemData, $translationsMapData);
                if ($faq->wasRecentlyCreated) {
                    return redirect()->route('platform.systems.faq.edit', [
                        'faq' => $faq->getKey()
                    ]);
                }

                Toast::info(__('Данные успешно сохранены'));

                return null;
            }
        );
    }

    public function saveDocuments(Request $request): void
    {
        $faqDocuments = [];
        foreach ($request->get('documents', []) as $k => $documentId) {
            $faqDocuments[$documentId] = [
                'sort' => $k
            ];
        }

        $this->item->documents()->syncWithoutDetaching($faqDocuments);

        Toast::info('Документы добавлены!');
    }

    public function deleteFaqDocument(string $faqDocument): void
    {
        $this->faqDocumentRepository->delete($faqDocument);
        Toast::info('Документ удален!');
    }
}
