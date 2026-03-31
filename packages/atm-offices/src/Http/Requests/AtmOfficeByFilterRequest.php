<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AtmOfficeByFilterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            't' => ['required', 'array',  Rule::in(['offices', 'atms', 'available'])],
            'v' => ['array'],
            'c' => ['array', 'required'],
            'c.tl' => ['array', 'required'],
            'c.br' => ['array', 'required'],
        ];
    }

    public function messages(): array
    {
        return [
            't.required' => 'Поле t обязательно для заполнения',
            't.array' => 'Поле t должно быть массивом',
            't.in' => 'Поле t содержит недопустимые значения. Допустимые значения: offices, atms, available',

            'v.array' => 'Поле v должно быть массивом',

            'c.required' => 'Поле c (координаты) обязательно для заполнения',
            'c.array' => 'Поле c должно быть массивом',

            'c.tl.required' => 'Поле c.tl (верхняя левая координата) обязательно для заполнения',
            'c.tl.array' => 'Поле c.tl должно быть массивом',

            'c.br.required' => 'Поле c.br (нижняя правая координата) обязательно для заполнения',
            'c.br.array' => 'Поле c.br должно быть массивом',
        ];
    }
}
