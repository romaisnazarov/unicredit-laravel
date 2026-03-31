<?php

declare(strict_types=1);

namespace Tech\Various\Content\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use LPhilippo\CastableFormRequest\Http\Requests\FormRequest;

final class NewsListRequest extends FormRequest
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
            'tags' => ['array'],
            'tags.*' => ['string', 'uuid'],
            'with_attachments' => ['bool'],
            'date_from' => [
                'date',
                'date_format:Y-m-d',
            ],
            'date_to' => [
                'date',
                'date_format:Y-m-d',
            ],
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
            'tags' => 'array',
            'tags.*' => 'string',
            'with_attachments' => 'bool',
            'date_from' => 'date',
            'date_to' => 'date',
            'per_page' => 'int',
            'page' => 'int',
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
            'with_attachments' => false,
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
