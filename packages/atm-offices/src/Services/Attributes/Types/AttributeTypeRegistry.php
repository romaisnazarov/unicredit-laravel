<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Services\Attributes\Types;

use Illuminate\Support\Collection;
use Orchid\Screen\Layouts\Modal;
use Tech\Atm\Office\Enums\AttributeTypeEnum;
use Tech\Atm\Office\Model\AttributeValue;

readonly class AttributeTypeRegistry implements AttributeType
{
    private function __construct(
        public AttributeType $type,
    ) {
    }

    public static function make(?int $type = null): static
    {
        return new static(match ($type) {
            AttributeTypeEnum::COLOR->value => new ColorType(),
            AttributeTypeEnum::PARTNER->value => new PartnerType(),
            default => new DefaultType(),
        });
    }


    public function platformModalEditValue(): Modal
    {
        return $this->type->platformModalEditValue();
    }

    public function prepareAttributeValue(AttributeValue $attributeValue): ?Collection
    {
        return $this->type->prepareAttributeValue($attributeValue);
    }

    public function prepareFilterAttributeValue(AttributeValue $attributeValue): ?Collection
    {
        return $this->type->prepareFilterAttributeValue($attributeValue);
    }
}
