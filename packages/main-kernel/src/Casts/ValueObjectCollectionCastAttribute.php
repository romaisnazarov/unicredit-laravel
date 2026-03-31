<?php

declare(strict_types=1);

namespace Tech\MainKernel\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Casts\Json;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * @template TObject of object
 *
 * @implements CastsAttributes<Collection<int, TObject>, array<string, mixed>>
 */
final readonly class ValueObjectCollectionCastAttribute implements CastsAttributes
{
    /**
     * @param class-string<TObject> $objectClass
     */
    public function __construct(private string $objectClass)
    {
    }

    /**
     * @param TObject $model
     * @param array<string, mixed> $attributes
     * @return Collection<int, TObject>
     */
    public function get(object $model, string $key, mixed $value, array $attributes): Collection
    {
        $collection = collect();

        if (! isset($attributes[$key])) {
            return $collection;
        }

        if (! method_exists($this->objectClass, 'fromArray')) {
            throw new InvalidArgumentException('Object class must have method fromArray');
        }

        $data = Json::decode($attributes[$key]);

        foreach ($data as $item) {
            $collection->add($this->objectClass::fromArray($item));
        }

        return $collection;
    }

    /**
     * @param TObject $model
     * @param array<string, mixed> $attributes
     * @return array<string, mixed>
     */
    public function set(object $model, string $key, mixed $value, array $attributes): array
    {
        return [$key => Json::encode($value)];
    }
}
