<?php

declare(strict_types=1);

namespace Tech\Various\Content\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use LPhilippo\CastableFormRequest\Http\Requests\FormRequest;

final class SearchSuggestionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string'],
            'limit' => ['integer'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function casts(): array
    {
        return [
            'title' => 'string',
            'limit' => 'int',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function defaults(): array
    {
        return [
            'limit' => 5,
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
