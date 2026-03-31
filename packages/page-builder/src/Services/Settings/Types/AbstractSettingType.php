<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Services\Settings\Types;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Tech\MainKernel\Enums\Language;
use Tech\Page\Builder\Model\Settings\Setting;
use Arr;

abstract class AbstractSettingType
{
    protected Setting $setting;

    protected string $locale;

    public function setSetting(Setting $setting): self
    {
        $this->setting = $setting;
        return $this;
    }

    public function setLocale(string $locale): self
    {
        $this->locale = $locale;
        return $this;
    }

    public function getCode(): string
    {
        return $this->setting->getAttribute('code');
    }
    abstract public static function name(): string;
    abstract public static function type(): int;

    public function platformLayouts(): array
    {
        return [
            Layout::columns([
                Layout::rows([
                    Input::make('item.code'),
                    ...array_map(static fn (Language $lang) => Input::make('item.translations_group.'.$lang->value.'.value.value')
                        ->title(sprintf('Значение [%s]', __($lang->name())))
                        ->required(), Language::cases()),
                    Button::make(__('Save'))
                        ->type(Color::BASIC)
                        ->icon('bs.check-circle')
                        ->method('save')
                ])
            ])
        ];
    }

    public function getRawValue()
    {
        $map = $this->setting->getAttribute('translations')?->keyBy('locale');
        $res = $map->get($this->locale);
        if ($res === null) {
            return null;
        }
        return $res->value ?? [];
    }

    public function getValue(): mixed
    {
        $value = $this->getRawValue() ?? [];
        return Arr::pull($value, 'value') ?: null;
    }

    public function getPlatformValue()
    {
        return $this->getValue();
    }
}
