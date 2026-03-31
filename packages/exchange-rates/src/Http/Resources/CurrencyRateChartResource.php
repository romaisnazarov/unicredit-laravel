<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CurrencyRateChartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return $this->resource;
    }
}
