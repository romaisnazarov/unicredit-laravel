<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CurrencyRateResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'unit' => 1,
            ...$this->resource
        ];
    }
}
