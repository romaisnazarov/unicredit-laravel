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
use Tech\Various\Content\Enums\Information\InformationItemTemplate;
use Tech\Various\Content\Models\Information\InformationItemInformation;
use Tech\Various\Content\Platform\Layouts\SectionStyleLayout;
use Tech\Various\Content\Repositories\Information\InformationItemInformationRepository;
use Tech\Various\Content\Repositories\Information\InformationRepository;
use Tech\Various\Content\Services\Information\InformationService;

class InformationType extends AbstractType
{
    public function __construct(
        protected InformationRepository                $informationRepository,
        protected InformationItemInformationRepository $informationItemInformationRepository,
        protected InformationService                   $informationService,
    ) {
    }

    public function getPlatformLayout(): null|Layout|array
    {
        return [
            new class ($this->informationItemInformationRepository, $this->informationRepository) extends Sortable {
                protected $target = 'information';
                protected $title = 'Информационный блок';
                protected $template = 'main-kernel::platform.zaryad-sortable';

                public function __construct(
                    protected InformationItemInformationRepository $informationItemInformationRepository,
                    protected InformationRepository                $informationRepository
                ) {
                }

                public function build(Repository $repository)
                {
                    $repository->set(
                        $this->target,
                        $this->informationItemInformationRepository->getByInformationItemId(
                            $repository->get('item')->getKey()
                        )
                    );
                    return parent::build($repository);
                }

                protected function columns(): iterable
                {
                    return [
                        Sight::make('')->render(
                            fn (InformationItemInformation $information) => $this->informationRepository->getById($information->information_id)?->title ?? ''
                        ),
                        Sight::make('', 'Шаблон')
                            ->render(
                                static fn (InformationItemInformation $information) => Select::make('templates|'.$information->id)
                                    ->fromEnum(InformationItemTemplate::class, 'name')
                                    ->value($information->template)
                                    ->horizontal()
                                    ->class('sight-select')
                            ),
                        Sight::make('', '')
                            ->render(
                                static fn (InformationItemInformation $information) => Link::make(__('Edit'))
                                    ->icon('bs.pencil')
                                    ->route('platform.systems.information.edit', [
                                        'information' => $information->information_id
                                    ])
                            ),
                        Sight::make()->render(static fn (InformationItemInformation $information) => Button::make('Удалить')
                            ->confirm('Вы уверены что хотите удалить?')
                            ->method('deleteInformationItemInformation', [
                                'informationItemInformation' => $information->id
                            ])),
                    ];
                }
            },
            \Orchid\Support\Facades\Layout::rows([
                Select::make('information')
                    ->title('Блоки для добавления')
                    ->multiple()
                    ->options(
                        $this->informationRepository->getAll()
                            ->pluck('title', 'id')
                    )
                    ->value('Не выбрана'),
                Button::make(__('Добавить'))
                    ->type(Color::BASIC)
                    ->icon('bs.check-circle')
                    ->method('saveInformations')
            ]),
            'Общая стилизация' => new SectionStyleLayout('item')
        ];
    }

    public function previewContentPlatform(): string
    {
        if ($this->item->id) {
            $information_Id = $this->informationItemInformationRepository->getByInformationItemId($this->item->id)->pluck('information_id')->first();
            $title = $information_Id ? $this->informationRepository->getById($information_Id)->title : '';
        }
        return $title ?? '';
    }

    public function getView(): ViewTypeDto
    {
        $res = $this->informationService->getByParentInformationId($this->item->id);
        $item = $this->informationItemInformationRepository->getByInformationItemId($this->item->id)?->first();
        $title = $this->informationRepository->getById($item->information_id)?->title;

        $template = isset($item->template) ?
            InformationItemTemplate::tryFrom($item->template)?->template() :
            InformationItemTemplate::INFORMATION_BASE->template();

        return new ViewTypeDto(
            'various-content::chunks.information.types.information',
            [
                'title' => preg_replace('/\[[^\]]*\]/', '', $title), //Удаляю постфикс для админки. Если его не иметь, то в админке запутаемся
                'info' => $res,
                'template' => $template,
                'settings' => $this->item?->tod?->settings,
            ]
        );
    }
}
