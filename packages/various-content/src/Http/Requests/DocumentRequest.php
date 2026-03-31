<?php

declare(strict_types=1);

namespace Tech\Various\Content\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use LPhilippo\CastableFormRequest\Http\Requests\FormRequest;
use Tech\Various\Content\Models\Documents\Document;

class DocumentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|string>
     */
    public function rules(): array
    {
        return [
            'uuid' => [
                'required',
                'string',
                'uuid',
                Rule::exists(Document::class, 'id')->where('active', true)
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'uuid.required' => 'ID обязательно для заполнения',
            'uuid.string' => 'ID должно быть строкой',
            'uuid.uuid' => 'ID должно быть формата UUID',
            'uuid.exists' => 'Документ с указанным ID не найден или не активен',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'uuid' => $this->route('uuid'),
        ]);
    }
}
