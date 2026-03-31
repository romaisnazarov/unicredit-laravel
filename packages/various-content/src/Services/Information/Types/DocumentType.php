<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layout;
use Orchid\Support\Facades\Layout as LayoutFacade;
use Orchid\Screen\Layouts\Sortable;
use Orchid\Screen\Repository;
use Orchid\Screen\Sight;
use Orchid\Support\Color;
use Tech\Various\Content\Enums\Information\InformationItemDocumentTemplate;
use Tech\Various\Content\Models\Information\InformationItemDocument;
use Tech\Various\Content\Repositories\Documents\DocumentRepository;
use Tech\Various\Content\Repositories\Information\InformationItemDocumentRepository;
use Tech\Various\Content\Services\Documents\DocumentService;

class DocumentType extends AbstractType
{
    public function __construct(
        protected DocumentRepository                $documentRepository,
        protected InformationItemDocumentRepository $informationItemDocumentRepository,
        protected DocumentService                   $documentService
    ) {
    }

    public function getPlatformLayout(): ?Layout
    {
        return LayoutFacade::split([
            LayoutFacade::rows([
                Select::make('documents')
                    ->title('Документы для добавления')
                    ->options(
                        $this->documentRepository->getAll()
                            ->pluck('translation_or_default.admin_title_or_default', 'id')
                    )
                    ->multiple()
                    ->value('Не выбраны'),

                Button::make(__('Add'))
                    ->type(Color::BASIC)
                    ->icon('bs.plus-circle')
                    ->method('saveDocuments')
            ]),

            new class ($this->informationItemDocumentRepository) extends Sortable {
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
                        Sight::make()
                            ->render(static fn (InformationItemDocument $informationItemDocument)
                                => Link::make('Перейти')
                                    ->route('platform.systems.document.edit', [
                                        'document' => $informationItemDocument->document_id
                                    ])),
                        Sight::make()
                            ->render(static fn (InformationItemDocument $informationItemDocument)
                                => Button::make('Удалить')
                                    ->confirm('Вы уверены что хотите удалить?')
                                    ->method('deleteInformationItemDocument', [
                                        'informationItemDocument' => $informationItemDocument->getKey()
                                    ])),
                    ];
                }
            },
        ]);
    }

    public function previewContentPlatform(): string
    {
        return '';
    }

    public function getView(): ViewTypeDto
    {
        $res = $this->documentService->getByInformationItemId($this->item->getKey());

        $template = isset($this->item->template) ?
            InformationItemDocumentTemplate::tryFrom($this->item->template)?->template() :
            InformationItemDocumentTemplate::DOCUMENT_BASE->template();

        return new ViewTypeDto($template, ['documents' => $res?->toArray()]);
    }
}
