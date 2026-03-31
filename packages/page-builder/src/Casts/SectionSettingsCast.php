<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Casts\Json;
use Illuminate\Database\Eloquent\Model;
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;

/**
 * @template TObject of object
 *
 * @implements CastsAttributes<SectionSettings, array<string, mixed>>
 */
final readonly class SectionSettingsCast implements CastsAttributes
{
    /**
     * @param TObject $model
     * @param array<string, mixed> $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): SectionSettings
    {
        if ($value !== null) {
            $value = Json::decode($value);
        }

        return SectionSettings::fromArray($value);
    }

    /**
     * @param TObject $model
     * @param array<string, mixed> $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value instanceof SectionSettings) {
            $value = $value->toArray();
        }

        return $value !== null ? Json::encode($value) : null;
    }
}
