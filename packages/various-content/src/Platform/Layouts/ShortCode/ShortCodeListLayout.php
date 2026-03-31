<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Layouts\ShortCode;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Various\Content\Models\ShortCode\ShortCode;
use Illuminate\Support\Facades\Auth;

final class ShortCodeListLayout extends Table
{
    protected $target = 'items';

    protected function columns(): iterable
    {
        return [
            TD::make(__('Actions'))
                ->align(TD::ALIGN_CENTER)
                ->width('100px')
                ->render(static fn (ShortCode $shortCode) => DropDown::make()
                    ->icon('bs.three-dots-vertical')
                    ->list([
                        Link::make(__('Edit'))
                            ->route('platform.systems.short_code.edit', $shortCode)
                            ->icon('bs.pencil'),
                        Button::make(__('Delete'))
                            ->icon('bs.trash3')
                            ->confirm(__('Вы уверены что хотите удалить?'))
                            ->method('remove', [
                                'id' => $shortCode->id,
                            ])
                            ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_DELETE->value)),
                    ])),
            TD::make('id', 'ID'),
            TD::make('short_code', 'Шорт-код'),
            TD::make('value', 'Значение')
        ];
    }
}
