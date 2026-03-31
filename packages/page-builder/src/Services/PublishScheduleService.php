<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Services;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Orchid\Support\Facades\Alert;
use Tech\Page\Builder\Enums\PublishScheduleStatus;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Model\PublishSchedule\PublishSchedule;
use Tech\Page\Builder\Repositories\PublishScheduleRepository;
use Tech\Various\Content\Models\Documents\Document;

final readonly class PublishScheduleService
{
    public function __construct(
        private PublishScheduleRepository $publishScheduleRepository,
        private PageBuilderService        $pageBuilderService,
    ) {
    }

    public function publishAll(): void
    {
        $pageBuilderType = $this->publishScheduleRepository->getObjectsForPublishByType(PageBuilder::class);
        $documentType = $this->publishScheduleRepository->getObjectsForPublishByType(Document::class);

        $this->publishPage($pageBuilderType);
        $this->publishDocument($documentType);
    }

    public function forcePublishPage(PublishSchedule $publishSchedule): void
    {
        $this->pageBuilderService->swap($publishSchedule->model->id, $publishSchedule->model->copy_id, $publishSchedule->author);

        $publishSchedule->update([
            'publish_date' => Carbon::now(),
            'status' => PublishScheduleStatus::FORCE_PUBLISHED->value
        ]);
    }

    public function forcePublishDocument(PublishSchedule $publishSchedule): void
    {
        $publishSchedule->model->update(['active' => true]);

        $publishSchedule->update([
            'publish_date' => Carbon::now(),
            'status' => PublishScheduleStatus::FORCE_PUBLISHED->value
        ]);
    }

    public function publishPage(Collection $publishSchedules): void
    {
        /** @var PublishSchedule $publishSchedule */
        foreach ($publishSchedules as $publishSchedule) {
            $this->pageBuilderService->swap($publishSchedule->model->id, $publishSchedule->model->copy_id, $publishSchedule->author);

            $publishSchedule->update([
                'publish_date' => Carbon::now(),
                'status' => PublishScheduleStatus::PUBLISHED->value
            ]);
        }
    }

    public function publishDocument(Collection $publishSchedules): void
    {
        /** @var PublishSchedule $publishSchedule */
        foreach ($publishSchedules as $publishSchedule) {
            $publishSchedule->model->update(['active' => true]);

            $publishSchedule->update([
                'publish_date' => Carbon::now(),
                'status' => PublishScheduleStatus::PUBLISHED->value
            ]);
        }
    }

    public function createPublishScheduleData(array $publishScheduleData, string $modelId, string $modelType): array
    {
        $publishScheduleData['start_date'] = Carbon::parse($publishScheduleData['start_date'])->format('Y-m-d H:i:s');

        if ($publishScheduleData['start_date'] < Carbon::now()) {
            Alert::error('Поле "Дата публикации" не должно быть в прошлом');

            return [];
        }
        $publishScheduleData['status'] = PublishScheduleStatus::NOT_PUBLISHED->value;
        $publishScheduleData['author'] = auth()->user()->name;
        $publishScheduleData['model_id'] = $modelId;
        $publishScheduleData['model_type'] = $modelType;

        return $publishScheduleData;
    }
}
