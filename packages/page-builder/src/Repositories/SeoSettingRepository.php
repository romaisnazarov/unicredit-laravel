<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Repositories;

use DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Model\SeoSettings\SeoSetting;
use Throwable;

final class SeoSettingRepository
{
    public function __construct(private SeoSetting $model)
    {
    }

    public function getPlatformPagination(): LengthAwarePaginator
    {
        return $this->model::query()->with(['translations'])->defaultSort('updated_at', 'desc')->paginate();
    }

    public function getFirstByPageId($pageBuilderId)
    {
        return $this->model::query()
            ->with(['redirectPageBuilder'])
            ->where('model_type', PageBuilder::class)
            ->where('model_id', $pageBuilderId)
            ->first();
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

    public function getModel(): SeoSetting
    {
        return $this->model;
    }
}
