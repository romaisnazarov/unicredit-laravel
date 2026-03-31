<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CurrencyRateIndexRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => [
                'required',
                'string'
            ],
            'date' => [
                'date_format:Y-m-d',
            ],
            'currency' => [
                'nullable',
                'string',
                'max:3',
                'regex:/^[A-Za-z]*$/'
            ]
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'currency.regex' => 'В поле "Поиск по валюте" можно ввести только коды валют (например: USD, RUR, EUR).',
            'currency.max' => 'Код валюты должен содержать не более 3 символов.',
        ];
    }
}
