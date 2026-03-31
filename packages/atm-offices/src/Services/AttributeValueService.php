<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Tech\Atm\Office\Model\AttributeValue;
use Tech\Atm\Office\Repositories\AttributeValueRepository;
use Tech\Atm\Office\Services\Attributes\Types\AttributeTypeRegistry;
use Tech\MainKernel\Traits\Cachable;
use Tech\Page\Builder\Model\Contracts\HasTranslation;

class AttributeValueService
{
    use Cachable;

    protected const string CACHE_KEY = 'attribute_values';

    public function __construct(
        protected AttributeValueRepository $repository,
        protected LocationService          $locationService,
        protected SegmentTimeService       $segmentTimeService,
    ) {
    }

    public function saveWithTranslationGroup(HasTranslation&Model $model, array $item, array $translations): ?string
    {
        $model->mergeFillable([
            'attribute_id'
        ]);

        if ($this->repository->saveFromPlatform($model, $item)) {
            $this->repository->saveTranslations($model, $translations);
        }

        return $model->getKey();
    }

    public function getByAttribute(string $id): Collection
    {
        return $this->repository->getByAttribute($id);
    }

    public function deleteByModel(AttributeValue $value): ?bool
    {
        return $this->repository->delete($value);
    }

    /**
     * @return Collection<string, string>
     * */
    public function getForSelectField(): Collection
    {
        return $this->repository
            ->getForSelectField()
            ->mapWithKeys(static fn (AttributeValue $value) => [
                $value->getKey() => implode(' > ', [
                    $value->getAttribute('attribute')->getAttribute('tod')->getAttribute('name'),
                    $value->getAttribute('tod')->getAttribute('name')
                ])
            ]);
    }


    public function filter(array $type)
    {
        $locationQuery = $this->locationService->getQueryExistsByFilter(
            $this->locationService->getFiltersByType($type)
        );

        $res = $this->repository->getFiltersByLocationQuery($locationQuery);

        return $res->groupBy('attribute_id')->map(static function (Collection $item) {
            $attr = $item->first()?->getAttribute('attribute');
            $registry = AttributeTypeRegistry::make($attr->getAttribute('type'));

            return collect([
                'name' => $attr->getAttribute('tod')->getAttribute('name'),
                'sort' => $attr->getAttribute('sort'),
                'values' => $item->map(static fn (AttributeValue $item) => $registry->prepareFilterAttributeValue($item)
                    ?? collect([
                        'name' => $item->getAttribute('tod')->getAttribute('name'),
                        'value' => $item->getKey()
                    ]))
            ]);
        })->filter()
            ->sortBy('sort')
            ->map(static fn ($item) => $item->forget('sort'))
            ->values();
    }

    public function getSegmentsTimeForSelectField(): Collection
    {
        return $this->segmentTimeService->getForSelectField();
    }
}
