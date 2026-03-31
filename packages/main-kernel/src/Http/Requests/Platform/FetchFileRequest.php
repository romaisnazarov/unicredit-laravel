<?php

declare(strict_types=1);

namespace Tech\MainKernel\Http\Requests\Platform;

use Illuminate\Foundation\Http\FormRequest;

class FetchFileRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'url' => 'required|url',
            'group' => 'nullable|string',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
