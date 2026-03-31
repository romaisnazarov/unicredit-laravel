<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Repositories;

use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\Page\Builder\Model\Settings\Setting;
use Tech\Page\Builder\Model\Settings\SettingTranslation;
use Throwable;

final class SettingRepository
{
    public function __construct(private Setting $model)
    {
    }

    public function getByCodes(array $codes): Collection
    {
        return $this->model::query()->with(['translations'])->defaultSort('updated_at', 'desc')->get();
    }

    public function getPlatformPagination(): LengthAwarePaginator
    {
        return $this->model::query()->with(['translations'])->defaultSort('updated_at', 'desc')->paginate();
    }

    /**
     * @throws Throwable
     */
    public function saveFromPlatform(Setting $model, array $data, array $translations = null): Setting
    {
        return DB::transaction(static function () use ($model, $data, $translations) {
            $model->fill($data)->save();
            if ($translations === null) {
                return $model;
            }

            $model->load('translations');

            /** @var Collection<string, SettingTranslation> $collectTranslations */
            $collectTranslations = $model->translations;
            $collectTranslations = $collectTranslations->keyBy('locale');
            foreach ($translations as $lang => $translation) {
                if ($collectTranslations->has($lang)) {
                    /** @var SettingTranslation $siteDictionaryTranslation */
                    $siteDictionaryTranslation = $collectTranslations->get($lang);
                    $siteDictionaryTranslation->update([
                        'value' => $translation['value'],
                    ]);
                    continue;
                }

                $model->translations()->create([
                    'value' => $translation['value'],
                    'locale' => $lang,
                ]);
            }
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

    public function getModel(): Setting
    {
        return $this->model;
    }
}
