<?php

declare(strict_types=1);

namespace Tech\MainKernel\Http\Requests\Platform;

use Illuminate\Foundation\Http\FormRequest;

class UploadVideoRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'file' => 'required|mimes:mp4|max:35120',
            'group' => 'nullable|string',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
