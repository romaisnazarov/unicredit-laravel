<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Repositories;

use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\Page\Builder\Enums\PublishScheduleStatus;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Model\PublishSchedule\PublishSchedule;
use Tech\Page\Builder\Model\SeoSettings\SeoSetting;
use Tech\Various\Content\Models\Documents\Document;
use Throwable;

final class PublishScheduleRepository
{
    public function __construct(private PublishSchedule $model)
    {
    }

    public function getPageTypePlatformPagination(): LengthAwarePaginator
    {
        return $this->model::query()
            ->with('model')
            ->where('model_type', PageBuilder::class)
            ->orderByDesc('start_date')
            ->paginate();
    }

    public function getDocumentTypePlatformPagination(): LengthAwarePaginator
    {
        return $this->model::query()
            ->with('model')
            ->where('model_type', Document::class)
            ->orderByDesc('start_date')
            ->paginate();
    }

    public function getObjectsForPublishByType(string $type): Collection
    {
        return $this->model::query()
            ->with('model')
            ->where('model_type', $type)
            ->where('active', true)
            ->where('start_date', '<=', now())
            ->where('status', PublishScheduleStatus::NOT_PUBLISHED->value)
            ->get();
    }

    /**
     * @throws Throwable
     */
    public function saveFromPlatform(SeoSetting $model, array $data): SeoSetting
    {
        return DB::transaction(static function () use ($model, $data) {
            $model->fill($data)->save();
            return $model;
        }, 2);
    }

    public function delete(string|Model $item): mixed
    {
        if ($item instanceof Model) {
            return $item->delete();
        }

        return $this->model::whereId($item)->delete();
    }

    public function getModel(): PublishSchedule
    {
        return $this->model;
    }
}
