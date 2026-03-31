<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layout;
use Orchid\Screen\Layouts\Sortable;
use Orchid\Screen\Repository;
use Orchid\Screen\Sight;
use Orchid\Support\Color;
use Tech\Various\Content\Enums\Programs\ProgramCardTemplate;
use Tech\Various\Content\Models\Information\InformationItemProgram;
use Tech\Various\Content\Repositories\Information\InformationItemProgramRepository;
use Tech\Various\Content\Repositories\Programs\ProgramRepository;
use Tech\Various\Content\Services\Programs\ProgramService;

class ProgramType extends AbstractType
{
    public function __construct(
        protected ProgramRepository $programRepository,
        protected InformationItemProgramRepository $informationItemProgramRepository,
        protected ProgramService $programService,
    ) {
    }

    public function getPlatformLayout(): Layout|array|null
    {
        return [
            new class ($this->informationItemProgramRepository) extends Sortable {
                protected $target = 'programs';
                protected $title = 'Список программ';
                protected $template = 'main-kernel::platform.zaryad-sortable';

                public function __construct(
                    protected InformationItemProgramRepository $informationItemProgramRepository
                ) {
                }

                public function build(Repository $repository)
                {
                    $repository->set(
                        $this->target,
                        $this->informationItemProgramRepository->getByInformationItemId(
                            $repository->get('item')->getKey()
                        )
                    );
                    return parent::build($repository);
                }

                protected function columns(): iterable
                {
                    return [
                        Sight::make('program.tod.title'),
                        Sight::make('', 'Шаблон')
                            ->render(
                                static fn (InformationItemProgram $itemProgram) => Select::make('templates|'.$itemProgram->id)
                                    ->fromEnum(ProgramCardTemplate::class, 'name')
                                    ->value($itemProgram->template)
                                    ->horizontal()
                                    ->class('sight-select')
                            ),
                        Sight::make('', '')
                            ->render(static fn (InformationItemProgram $itemProgram) => Link::make(__('Edit'))
                                ->icon('bs.pencil')
                                ->route('platform.systems.program.edit', [
                                    'program' => $itemProgram->program_id
                                ])),
                        Sight::make()->render(static fn (InformationItemProgram $informationItemProgram) => Button::make('Удалить')
                            ->confirm('Вы уверены что хотите удалить?')
                            ->method('deleteInformationItemProgram', [
                                'informationItemProgram' => $informationItemProgram->getKey()
                            ])),
                    ];
                }
            },
            \Orchid\Support\Facades\Layout::rows([
                Select::make('programs')
                    ->title('Программы для добавления')
                    ->options(
                        $this->programRepository->getAll()
                            ->pluck('translation_or_default.title', 'id')
                    )->multiple()
                    ->value('Не выбраны'),
                Button::make(__('Добавить программы'))
                    ->type(Color::BASIC)
                    ->icon('bs.check-circle')
                    ->method('savePrograms')
            ])
        ];
    }

    public function previewContentPlatform(): string
    {
        if ($this->item->id) {
            $title = $this->programService->getByInformationItemId($this->item->getKey())?->first()?->tod?->title;
        }
        return $title ?? '';
    }

    public function getView(): ViewTypeDto
    {
        $res = $this->programService->getByInformationItemId($this->item->getKey());

        return new ViewTypeDto(
            'various-content::chunks.information.types.programs',
            [
                'programs' => $res,
            ]
        );
    }
}
