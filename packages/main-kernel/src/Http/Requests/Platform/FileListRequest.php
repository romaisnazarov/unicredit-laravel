<?php

declare(strict_types=1);

namespace Tech\MainKernel\Http\Requests\Platform;

use Illuminate\Foundation\Http\FormRequest;

class FileListRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'images_id' => 'required|array',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
