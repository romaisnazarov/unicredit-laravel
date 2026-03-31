<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PageBuilderEditRequest extends FormRequest
{
    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'page.seoSetting.redirect' => 'required|boolean',
            'page.seoSetting.redirect_page_builder_id' => [
                'nullable',
                'required_if:page.seoSetting.redirect,true',
            ],
            'page.publishSchedule.start_date' => [
                'nullable',
                'required_if:page.publishSchedule.active,true',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'page.seoSetting.redirect_page_builder_id.required_if' =>
                'Поле "Страница для редиректа" обязательно, когда включен редирект.'
        ];
    }
}
