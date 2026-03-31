<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Various\Content\Enums\ProgramTemplate;
use Tech\Various\Content\Models\Programs\Program;
use Tech\Various\Content\Services\Platform\ModelSaver;
use Tech\Various\Content\Services\Programs\ProgramService;
use Tech\Various\Content\Views\Dto\ProgramsListDto;

final class ProgramView extends AbstractView
{
    public function __construct(
        private readonly ProgramService $programService,
        private readonly ModelSaver $modelSaver,
    ) {
    }

    public static function name(): string
    {
        return 'Программа';
    }

    public static function slug(): string
    {
        return 'program';
    }

    public function view(Request $request): void
    {
        $section = $this->pageSectionBuilder;

        $programs = $this->programService->withCache()->getBySectionBuilderId($section->id);

        if ($section->translation_or_default === null || $programs === null || $programs->count() !== 1) {
            $this->fail();
        }

        $this->programService->replaceShortCodes($programs);

        $this->setDto(new ProgramsListDto(
            title: $section->translation_or_default->title,
            programs: $programs,
            settings: $section->translation_or_default?->settings,
            id: $section->id
        ));

        $this->template = isset($section->template)
            ? ProgramTemplate::tryFrom($section->template)?->template()
            : ProgramTemplate::BASE->template();
    }

    public function modifySectionOnQuery(PageSectionBuilder $section): void
    {
        $section->loadMissing('programs.translation_or_default');
        $section->setAttribute('current_program_id', $section->programs->first()?->id);
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [
            'Список элементов' => new class () extends Rows {
                protected function fields(): iterable
                {
                    return [
                        Select::make('section.current_program_id')
                            ->fromQuery(Program::query()->with('tod'), 'tod.admin_title_or_default', 'id')
                            ->empty('Не выбрано')
                            ->title('Программа'),
                    ];
                }
            },
            'Шаблон' => new class () extends Rows {
                protected function fields(): iterable
                {
                    return [
                        Select::make('section.template')
                            ->required()
                            ->title('Шаблон вывода')
                            ->fromEnum(ProgramTemplate::class, 'name'),
                    ];
                }
            },

        ];
    }

    public function useFullSectionSave(): bool
    {
        return true;
    }

    public function savePlatform(Request $request, PageSectionBuilder $sectionBuilder): bool
    {
        $data = $request->collect('section');

        $data['programs'] = [$data['current_program_id']];
        unset($data['current_program_id']);

        $dataForSave = $this->modelSaver->prepareData($data, ['programs']);
        $syncClosure = $this->modelSaver->makeSyncClosure();
        $this->modelSaver->saveFromPlatform($sectionBuilder, $dataForSave, $syncClosure);

        return true;
    }
}
