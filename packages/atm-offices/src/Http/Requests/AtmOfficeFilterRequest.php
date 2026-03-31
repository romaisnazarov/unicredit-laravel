<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AtmOfficeFilterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            't' => ['required', 'array',  Rule::in(['offices', 'atms', 'available'])]
        ];
    }
}
