<?php

declare(strict_types=1);

namespace Tech\Main\Kernel\Tests\Unit;

use Orchid\Attachment\Models\Attachment;
use PHPUnit\Framework\Attributes\DataProvider;
use Tech\Main\Kernel\Tests\Support\Fakes\MobileFirstBreakpointStrategy;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\MainKernel\Services\AppBreakpointStrategy;
use Tests\TestCase;
use Tech\MainKernel\Views\Picture;

final class PictureTest extends TestCase
{
    private function createAttachment(): Attachment
    {
        return $this->createMock(Attachment::class);
    }

    private function createPictureComponent(array $attachments): Picture
    {
        return new Picture(
            null,
            null,
            collect($attachments),
            app(AppBreakpointStrategy::class)
        );
    }

    #[DataProvider('provide_breakpoint_combinations_provider')]
    public function test_breakpoint_combinations(array $breakpoints, array $expectedSources, ?string $expectedImage): void
    {
        $attachments = [];
        foreach ($breakpoints as $bp) {
            $attachments[$bp] = $this->createAttachment();
        }
        $picture = $this->createPictureComponent($attachments);
        $view = $picture->render();
        $viewData = $view->getData();

        $this->assertEquals(
            $expectedSources,
            $viewData['sources']->keys()->all(),
            "Failed source for breakpoints: ".implode('+', $breakpoints)
        );

        $actualImageKey = array_search($viewData['image'], $attachments, true);
        $this->assertEquals(
            $expectedImage ?? BreakpointEnum::default()->name,
            $actualImageKey,
            "Failed image for breakpoints: ".implode('+', $breakpoints)
        );
    }

    public static function provide_breakpoint_combinations_provider(): array
    {
        return [
            [['XXL', 'XS'], ['XS'], 'XXL'],
            [['XXL', 'LG'], ['LG'], 'XXL'],
            [['LG', 'XS'], ['XS'], 'LG'],
            [['XXL'], [], 'XXL'],
            [['LG'], [], 'LG'],
            [['XS'], [], 'XS'],
        ];
    }

    public function test_renders_sources_in_correct_order(): void
    {
        $attachments = [
            BreakpointEnum::XXL->name => $this->createAttachment(),
            BreakpointEnum::LG->name => $this->createAttachment(),
            BreakpointEnum::XS->name => $this->createAttachment(),
        ];

        $picture = $this->createPictureComponent($attachments);
        $view = $picture->render();
        $viewData = $view->getData();

        $this->assertEquals(
            ['XS', 'LG'],
            $viewData['sources']->keys()->all()
        );
    }

    public function test_mobile_first_renders_sources_in_correct_order(): void
    {
        $strategy = app(MobileFirstBreakpointStrategy::class);
        $picture = new Picture(
            null,
            null,
            collect([
                'XS'  => $this->createAttachment(),
                'XXL' => $this->createAttachment(),
                'LG'  => $this->createAttachment(),
            ]),
            $strategy
        );

        $view = $picture->render();
        $this->assertEquals(
            ['XXL', 'LG'],
            $view->getData()['sources']->keys()->all()
        );
    }

    public function test_filters_invalid_breakpoints(): void
    {
        $attachments = [
            'XXL' => $this->createAttachment(),
            'MD' => $this->createAttachment(),
            'LG' => $this->createAttachment(),
        ];

        $picture = $this->createPictureComponent($attachments);
        $view = $picture->render();
        $viewData = $view->getData();

        $this->assertEquals(['LG'], $picture->attachments->keys()->all());
        $this->assertSame($attachments['XXL'], $viewData['image']);
    }

    public function test_removes_null_attachments(): void
    {
        $attachments = [
            'XXL' => null,
            'LG' => $this->createAttachment(),
            'XS' => null,
        ];

        $picture = $this->createPictureComponent($attachments);
        $this->assertTrue($picture->shouldRender());
        $view = $picture->render();
        $viewData = $view->getData();

        $this->assertEmpty($viewData['sources']);
        $this->assertSame($attachments['LG'], $viewData['image']);
    }
}
