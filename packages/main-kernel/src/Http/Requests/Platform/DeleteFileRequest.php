<?php

declare(strict_types=1);

namespace Tech\MainKernel\Http\Requests\Platform;

use Illuminate\Foundation\Http\FormRequest;

class DeleteFileRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'id' => 'required|integer|exists:attachments,id',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
