<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CurrencyRateChartRequest extends FormRequest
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
            'currency_debit' => [
                'required',
                'string'
            ],
            'currency_credit' => [
                'required',
                'string'
            ],
            'date_from' => [
                'date',
                'date_format:Y-m-d',
                //                'before:date_to'
            ],
            'date_to' => [
                'date',
                'date_format:Y-m-d',
                //                'after:date_from'
            ]
        ];
    }
}
