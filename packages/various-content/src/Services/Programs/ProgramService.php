<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Programs;

use DB;
use Illuminate\Support\Collection;
use Tech\MainKernel\Traits\Cachable;
use Tech\Various\Content\Models\Information\InformationItemProgram;
use Tech\Various\Content\Repositories\Information\InformationItemProgramRepository;
use Tech\Various\Content\Repositories\Programs\PageSectionBuilderProgramRepository;
use Tech\Various\Content\Repositories\Programs\ProgramRepository;
use Tech\Various\Content\Services\ShortCodes\ShortCodeService;

final readonly class ProgramService
{
    use Cachable;

    private const string CACHE_KEY = 'program';

    public function __construct(
        private ProgramRepository                   $programRepository,
        private InformationItemProgramRepository    $informationItemProgramRepository,
        private PageSectionBuilderProgramRepository $sectionProgramRepository,
        private ShortCodeService $shortCodeService,
    ) {
    }

    public function getByInformationItemId(string $informationItemId): ?Collection
    {
        $sectionPrograms = $this->informationItemProgramRepository->getByInformationItemId($informationItemId);
        if ($sectionPrograms->isEmpty()) {
            return null;
        }

        $programsIds = $sectionPrograms->pluck('program_id')->toArray();
        $programs = $this->programRepository->getById($programsIds)->keyBy('id');

        if ($programs->isEmpty()) {
            return null;
        }

        return $sectionPrograms->map(static fn (InformationItemProgram $itemProgram) => $programs->get($itemProgram->program_id)->setAttribute('template', $itemProgram->template));
    }

    public function getBySectionBuilderId(string $sectionId): ?Collection
    {
        $sectionItems = $this->sectionProgramRepository->getItemsIdBySectionId($sectionId);

        if ($sectionItems->isEmpty()) {
            return null;
        }

        $itemsId = $sectionItems->pluck('program_id')->toArray();
        $items = $this->programRepository->getById($itemsId);

        if ($items->isEmpty()) {
            return null;
        }

        return $items;
    }

    /**
     * @throws Throwable
     */
    public function syncBySectionBuilderId(string $sectionId, array $itemsId): bool
    {
        $sectionItems = $this->sectionProgramRepository->getBySectionId($sectionId);

        DB::transaction(function () use ($sectionId, $sectionItems, $itemsId): void {
            if ($sectionItems->isNotEmpty()) {
                $this->sectionProgramRepository->multiDelete($sectionItems->pluck('id')->toArray());
            }

            $itemsInsert = [];
            foreach ($itemsId as $itemId) {
                $itemsInsert[] = [
                    'page_section_builder_id' => $sectionId,
                    'program_id' => $itemId
                ];
            }

            $this->sectionProgramRepository->multiInsert($itemsInsert);
        });

        return true;
    }

    public function replaceShortCodes(Collection $programs): void
    {
        foreach ($programs as &$program) {
            if ($program->tod?->short_description) {
                $program->tod->short_description = $this->shortCodeService->replaceShortCodes($program->tod->short_description);
            }

            if ($program->tod?->content) {
                $contents = [];
                foreach ($program->tod->content as $content) {
                    $contents[] = [
                        'text' => $content['text'] ? $this->shortCodeService->replaceShortCodes($content['text']) : $content['text'],
                        'type' => $content['type'] ?? null,
                        'divider' => $content['divider'] ?? null,
                        'class' => $content['class'] ?? null,
                    ];
                }
                $program->setAttribute('contents_tod', $contents);
            }
        }
    }
}
