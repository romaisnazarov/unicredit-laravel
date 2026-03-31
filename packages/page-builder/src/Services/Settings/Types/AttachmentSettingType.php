<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Services\Settings\Types;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection as SupportCollection;
use Orchid\Attachment\Models\Attachment;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Attach;
use Orchid\Screen\Fields\Input;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Tech\MainKernel\Enums\Language;
use Tech\Page\Builder\Enums\SettingType;

final class AttachmentSettingType extends AbstractSettingType
{
    public static ?Collection $attachments = null;

    public static function name(): string
    {
        return SettingType::ATTACHMENT->name();
    }

    public static function type(): int
    {
        return SettingType::ATTACHMENT->value;
    }

    public function getValue(): mixed
    {
        $attachmentId = $this->getPlatformValue();

        return self::$attachments?->where('id', $attachmentId)->first() ?? Attachment::query()->find($attachmentId);
    }

    public function getPlatformValue(): mixed
    {
        $value = $this->getRawValue() ?? [];

        return Arr::pull($value, 'value') ?: null;
    }

    public function platformLayouts(): array
    {
        return [
            Layout::columns([
                Layout::rows([
                    Input::make('item.code'),
                    ...array_reduce(
                        Language::cases(),
                        static function (array $carry, Language $lang) {
                            $carry[] = Attach::make('item.translations_group.'.$lang->value.'.value.value')
                                ->title(sprintf('Значение [%s]', __($lang->name())))
                                ->required();
                            $carry[] = Input::make('item.translations_group.'.$lang->value.'.value.image_text')
                                ->title(sprintf('Текст к картинке [%s]', __($lang->name())));

                            return $carry;
                        },
                        []
                    ),
                    Button::make(__('Save'))
                        ->type(Color::BASIC)
                        ->icon('bs.check-circle')
                        ->method('save')
                ])
            ])
        ];
    }

    /**
     * @param SupportCollection<int, AbstractSettingType> $handlers
     */
    public static function getItemsForMemory(SupportCollection $handlers): void
    {
        $attachmentData = $handlers
            ->filter(static fn (AbstractSettingType $handler) => $handler instanceof AttachmentSettingType)
            ->map(static fn (AttachmentSettingType $handler) => $handler->getRawValue())
            ->toArray();
        $attachmentIds = array_column($attachmentData, 'value');

        if (empty($attachmentIds)) {
            return;
        }

        self::$attachments = Attachment::query()->whereIn('id', $attachmentIds)->get();
    }
}
