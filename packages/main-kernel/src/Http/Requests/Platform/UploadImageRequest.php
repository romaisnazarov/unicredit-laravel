<?php

declare(strict_types=1);

namespace Tech\MainKernel\Http\Requests\Platform;

use Illuminate\Foundation\Http\FormRequest;

class UploadImageRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'image' => 'required|image|max:5120',
            'group' => 'nullable|string',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
