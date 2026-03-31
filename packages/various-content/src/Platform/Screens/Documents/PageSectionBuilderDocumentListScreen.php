<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Documents;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Sortable;
use Orchid\Screen\Repository;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Repositories\Pages\PageSectionBuilderRepository;
use Tech\Various\Content\Models\Documents\PageSectionBuilderDocument;
use Tech\Various\Content\Repositories\Documents\DocumentRepository;
use Tech\Various\Content\Repositories\Documents\PageSectionBuilderDocumentRepository;

final class PageSectionBuilderDocumentListScreen extends Screen
{
    public ?string $sectionId = null;
    public ?Collection $items = null;
    public ?PageSectionBuilder $pageSection = null;

    public function __construct(
        protected DocumentRepository                   $documentRepository,
        protected PageSectionBuilderDocumentRepository $sectionBuilderDocumentRepository,
        protected PageSectionBuilderRepository         $pageSectionRepository
    ) {
    }

    public function query(string $section): array
    {
        return [
            'sectionId' => $section,
            'items' => $this->sectionBuilderDocumentRepository->getBySectionId($section),
            'pageSection' => $section ? $this->pageSectionRepository->findById($section) : null,
        ];
    }

    public function name(): ?string
    {
        return __('Документы секции');
    }

    public function commandBar(): array
    {
        if ($this->pageSection !== null) {
            return [
                Link::make('Вернуться в секцию')
                    ->route('platform.systems.pages.sections.main', [
                        'page' => $this->pageSection->getAttribute('page')->getKey(),
                        'section' => $this->sectionId
                    ])
            ];
        } else {
            return [];
        }
    }

    public function layout(): iterable
    {
        return [
            Layout::split([
                new class ($this->sectionBuilderDocumentRepository, $this->sectionId) extends Sortable {
                    protected $target = 'items';
                    protected $title = 'Список документов';

                    public function __construct(
                        protected PageSectionBuilderDocumentRepository $repo,
                        protected string $sectionId
                    ) {
                    }

                    public function build(Repository $repository)
                    {
                        $repository->set(
                            $this->target,
                            $this->repo->getBySectionId($this->sectionId)
                        );
                        return parent::build($repository);
                    }

                    protected function columns(): iterable
                    {
                        return [
                            Sight::make('document.tod.title', 'Название'),
                            Sight::make()->render(
                                static fn (PageSectionBuilderDocument $doc) =>
                            Link::make('Перейти')
                                ->route('platform.systems.document.edit', [
                                    'document' => $doc->document_id
                                ])
                            ),
                            Sight::make()->render(
                                static fn (PageSectionBuilderDocument $doc) =>
                            Button::make('Удалить')
                                ->confirm('Вы уверены, что хотите удалить документ из секции?')
                                ->method('delete', ['id' => $doc->getKey()])
                            ),
                        ];
                    }
                },
                Layout::rows([
                    Select::make('documents')
                        ->title('Документы для добавления')
                        ->options(
                            $this->documentRepository->getAll()
                                ->pluck('translation_or_default.admin_title_or_default', 'id')
                                ->except($this->items->pluck('document_id'))
                        )->multiple()
                        ->value('Не выбраны'),
                    Button::make(__('Add'))
                        ->type(Color::BASIC)
                        ->icon('bs.plus-circle')
                        ->method('save')
                ])
            ]),

        ];
    }

    public function save(Request $request): void
    {
        $sectionDocuments = [];
        foreach ($request->get('documents') as $k => $documentId) {
            $sectionDocuments[] = [
                'page_section_builder_id' => $this->sectionId,
                'document_id' => $documentId,
                'sort' => $k
            ];
        }

        $this->sectionBuilderDocumentRepository->multiInsert($sectionDocuments);

        Toast::info('Документы добавлены!');
    }

    public function delete(Request $request): void
    {
        $id = $request->get('id');

        $this->sectionBuilderDocumentRepository->delete($id);

        Toast::info('Документ удалён из секции!');
    }
}
