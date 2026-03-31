<?php

declare(strict_types=1);

namespace Tech\Various\Content\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use LPhilippo\CastableFormRequest\Http\Requests\FormRequest;
use Tech\Various\Content\Enums\SearchType;

final class SearchRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'active' => ['bool'],
            'title' => ['string', 'min:3'],
            'type' => ['sometimes', 'array'],
            'type.*' => ['sometimes', Rule::enum(SearchType::class)],
            'date_from' => ['sometimes', 'date'],
            'date_to' => ['sometimes', 'date'],
            'per_page' => ['int'],
            'page' => ['int'],
        ];
    }

    /**
     * @return array<string,string>
     */
    public function casts(): array
    {
        return [
            'active' => 'bool',
            'title' => 'string',
            'per_page' => 'int',
            'page' => 'int',
            'type' => 'array',
        ];
    }

    /**
     * @inheritdoc
     *
     * @return array<string, mixed>
     */
    public function defaults(): array
    {
        return [
            'active' => true,
            'per_page' => 10,
            'page' => 1,
        ];
    }

    protected function prepareForValidation(): self
    {
        return $this->replace(
            array_merge(
                $this->defaults(),
                $this->all()
            )
        );
    }
}
