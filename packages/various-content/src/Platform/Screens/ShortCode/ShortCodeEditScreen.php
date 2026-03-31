<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\ShortCode;

use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\History\Services\Events\EventHistoryService;
use Tech\History\Services\Events\UpdateEvent;
use Tech\Various\Content\Models\ShortCode\ShortCode;
use Tech\Various\Content\Repositories\ShortCode\ShortCodeRepository;
use Tech\Various\Content\Platform\Layouts\ShortCode\ShortCodeShortCodeLayout;
use Tech\Various\Content\Platform\Layouts\ShortCode\ShortCodeValueLayout;

final class ShortCodeEditScreen extends Screen
{
    public ?ShortCode $shortCode = null;

    public function __construct(
        protected ShortCodeRepository $shortCodeRepository,
    ) {
    }

    /**
     * @return ShortCode[]
     */
    public function query(ShortCode $shortCode): array
    {
        return [
            'shortCode' => $shortCode
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): string
    {
        return $this->shortCode?->exists ? 'Редактирование' : 'Создание';
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Button::make(__('Save'))
                ->type(Color::BASIC)
                ->icon('bs.check-circle')
                ->method('save')
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::block([
                ShortCodeShortCodeLayout::class,
                ShortCodeValueLayout::class
            ])
        ];
    }

    public function save(ShortCode $shortCode, Request $request)
    {
        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->shortCodeRepository,
                $shortCode->id,
                $request->user()->id
            ),
            function () use ($shortCode, $request) {
                $this->shortCodeRepository->save($shortCode, $request->get('shortCode'));

                Toast::info(__('Данные успешно сохранены'));

                return redirect()->route('platform.systems.short_code.edit', $shortCode);
            }
        );
    }
}
