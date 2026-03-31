<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Import\Handlers\Atm;

use Illuminate\Contracts\Support\Arrayable;
use Tech\Atm\Office\Enums\LocationType;

class AtmImportDto implements Arrayable
{
    protected ?string $description = null;

    private function __construct(
        protected string       $extId,
        protected LocationType $type,
        protected string       $name,
        protected string       $address,
        protected float        $latitude,
        protected float        $longitude,
        protected string       $locale,
        protected string       $hash,
        protected ?string      $timezone,
    ) {
    }

    public static function make(
        string       $extId,
        LocationType $type,
        string       $name,
        string       $address,
        float        $latitude,
        float        $longitude,
        string       $locale,
        ?string      $timezone = null,
        ?string      $description = null
    ): AtmImportDto {
        $h = md5(
            round($latitude, 5).
            round($longitude, 5).
            mb_strtolower(mb_trim($name)).
            mb_strtolower(mb_trim($address)).
            mb_strtolower(mb_trim($description))
        );

        $obj = new self(
            $extId,
            $type,
            $name,
            $address,
            $latitude,
            $longitude,
            $locale,
            $h,
            $timezone
        );

        $obj->description = $description;

        return $obj;
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'type' => $this->type->value,
            'address' => $this->address,
            'lat' => $this->latitude,
            'lon' => $this->longitude,
            'locale' => $this->locale,
            'timezone' => $this->timezone,
            'hash' => $this->hash,
        ];
    }
}
