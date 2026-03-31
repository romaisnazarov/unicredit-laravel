<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Services\Attributes\Types;

use Illuminate\Support\Collection;
use Orchid\Screen\Layouts\Modal;
use Tech\Atm\Office\Model\AttributeValue;

interface AttributeType
{
    public function platformModalEditValue(): Modal;

    public function prepareAttributeValue(AttributeValue $attributeValue): ?Collection;
    public function prepareFilterAttributeValue(AttributeValue $attributeValue): ?Collection;
}
