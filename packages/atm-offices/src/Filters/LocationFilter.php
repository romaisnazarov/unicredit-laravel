<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Filters;

use Illuminate\Cache\TaggableStore;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tech\MainKernel\Filters\AbstractFilter;

class LocationFilter extends AbstractFilter
{
    public const string TYPE = 'type';

    public const string ATTRIBUTE_VALUES = 'v';

    public const string LOCALE = 'locale';

    public const string COORDINATE = 'c';

    public const string AVAILABLE = 'available';

    protected function getCallbacks(): array
    {
        return [
            self::TYPE => [$this, self::TYPE],
            self::ATTRIBUTE_VALUES => [$this, self::ATTRIBUTE_VALUES],
            self::LOCALE => [$this, self::LOCALE],
            self::COORDINATE => [$this, self::COORDINATE],
            self::AVAILABLE => [$this, self::AVAILABLE]
        ];
    }

    public function available(Builder $builder, true $value): void
    {
        $builder->whereExists(static function ($query): void {
            $query->selectRaw('1')
                ->from('location_segment_time')
                ->join('segment_times', 'segment_times.id', '=', 'location_segment_time.segment_time_id')
                ->whereColumn('location_segment_time.location_id', 'locations.id')
                ->whereNotNull('locations.timezone')
                ->whereRaw("
                    segment_times.day = EXTRACT(ISODOW FROM NOW() AT TIME ZONE locations.timezone)
                    AND segment_times.start <= (NOW() AT TIME ZONE locations.timezone)::time
                    AND segment_times.end >= (NOW() AT TIME ZONE locations.timezone)::time
                ");
        });
    }

    public function type(Builder $builder, array $value): void
    {
        if (empty($value)) {
            return;
        }

        $builder->whereIn($builder->qualifyColumn('type'), $value);
    }

    public function v(Builder $builder, array $value): void
    {
        $cache = Cache::store();

        $cacheKey = 'location_filter_partner_attribute_value_ids';
        $cacheTags = array_filter(['attribute_values', config('cache.custom_tag')]);

        $getPartnerIds = static fn (): array => DB::table('attribute_values')
            ->join('attributes', 'attributes.id', '=', 'attribute_values.attribute_id')
            ->where('attributes.code', 'partners')
            ->pluck('attribute_values.id')
            ->toArray();

        $partnerAttributeValueIds = (!empty($cacheTags) && $cache->getStore() instanceof TaggableStore)
            ? $cache->tags($cacheTags)->remember($cacheKey, 3600, $getPartnerIds)
            : Cache::remember($cacheKey, 3600, $getPartnerIds);

        if (empty($partnerAttributeValueIds)) {
            if (!empty($value)) {
                $valueCount = count($value);
                $placeholders = implode(',', array_fill(0, $valueCount, '?'));
                $builder->whereRaw(
                    "(SELECT COUNT(*) FROM attribute_value_location WHERE location_id = locations.id AND attribute_value_id IN ({$placeholders})) = ?",
                    array_merge($value, [$valueCount])
                );
            }
            return;
        }

        if (empty($value)) {
            $builder->whereDoesntHave('attribute_values', static function (Builder $query) use ($partnerAttributeValueIds): void {
                $query->whereIn('attribute_values.id', $partnerAttributeValueIds);
            });
            return;
        }

        $partnerValues = array_intersect($value, $partnerAttributeValueIds);
        $otherValues = array_diff($value, $partnerAttributeValueIds);

        if (!empty($partnerValues)) {
            $builder->where(static function (Builder $query) use ($partnerAttributeValueIds, $partnerValues, $otherValues): void {
                $query->where(static function (Builder $partnerQuery) use ($partnerValues, $otherValues): void {
                    $partnerQuery->whereHas('attribute_values', static function (Builder $builder) use ($partnerValues): void {
                        $builder->whereIn('attribute_values.id', $partnerValues);
                    });

                    if (!empty($otherValues)) {
                        $otherValuesCount = count($otherValues);
                        $placeholders = implode(',', array_fill(0, $otherValuesCount, '?'));
                        $partnerQuery->whereRaw(
                            "(SELECT COUNT(*) FROM attribute_value_location WHERE location_id = locations.id AND attribute_value_id IN ({$placeholders})) = ?",
                            array_merge($otherValues, [$otherValuesCount])
                        );
                    }
                });

                $query->orWhere(static function (Builder $subQuery) use ($partnerAttributeValueIds, $otherValues): void {
                    $subQuery->whereDoesntHave('attribute_values', static function (Builder $query) use ($partnerAttributeValueIds): void {
                        $query->whereIn('attribute_values.id', $partnerAttributeValueIds);
                    });

                    if (!empty($otherValues)) {
                        $otherValuesCount = count($otherValues);
                        $placeholders = implode(',', array_fill(0, $otherValuesCount, '?'));
                        $subQuery->whereRaw(
                            "(SELECT COUNT(*) FROM attribute_value_location WHERE location_id = locations.id AND attribute_value_id IN ({$placeholders})) = ?",
                            array_merge($otherValues, [$otherValuesCount])
                        );
                    }
                });
            });
        } else {
            $builder->whereDoesntHave('attribute_values', static function (Builder $query) use ($partnerAttributeValueIds): void {
                $query->whereIn('attribute_values.id', $partnerAttributeValueIds);
            });

            $valueCount = count($value);
            $placeholders = implode(',', array_fill(0, $valueCount, '?'));
            $builder->whereRaw(
                "(SELECT COUNT(*) FROM attribute_value_location WHERE location_id = locations.id AND attribute_value_id IN ({$placeholders})) = ?",
                array_merge($value, [$valueCount])
            );
        }
    }

    public function locale(Builder $builder, string $value): void
    {
        $builder->where($builder->qualifyColumn('locale'), $value);
    }

    public function c(Builder $builder, array $value): void
    {
        [
            $minLat,
            $maxLat,
            $minLon,
            $maxLon
        ] = $this->normalizeBoundingBox($value);

        $builder->where(static function ($query) use ($builder, $minLat, $maxLat, $minLon, $maxLon): void {
            $query->whereBetween($builder->qualifyColumn('lat'), [$minLat, $maxLat])
                ->whereBetween($builder->qualifyColumn('lon'), [$minLon, $maxLon]);
        });
    }

    protected function normalizeBoundingBox(array $c): array
    {
        [$tlLon, $tlLat] = $c['tl'];
        [$brLon, $brLat] = $c['br'];

        $minLat = min($tlLat, $brLat);
        $maxLat = max($tlLat, $brLat);
        $minLon = min($tlLon, $brLon);
        $maxLon = max($tlLon, $brLon);

        return [
            $minLat,
            $maxLat,
            $minLon,
            $maxLon
        ];
    }
}
