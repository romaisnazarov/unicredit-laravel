<?php

declare(strict_types=1);

namespace Tech\Migrator\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use NicoVerbruggen\ImageGenerator\ImageGenerator;
use Orchid\Attachment\File;
use Orchid\Attachment\Models\Attachment;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\Various\Content\Enums\AttachmentType;

final class ImageHelper
{
    public static function generateAndLoadAttachmentIfNotExist(
        int $width,
        int $height,
        ?string $group = null,
        string $name = '',
        string $bgColor = '#262626',
        string $textColor = '#fff'
    ): int {
        if (empty($name)) {
            $name = self::makeNameBySizes($width, $height);
        }

        $originalName = self::makeFakeOriginalName($name);
        $existAttachment = Attachment::where('original_name', $originalName)->first();

        if ($existAttachment !== null) {
            return $existAttachment->id;
        }

        $fakePlaceholderPath = self::generatePlaceholder($width, $height, $name, $bgColor, $textColor);

        return self::loadAttachment(
            $fakePlaceholderPath,
            $originalName,
            $group ?? 'fake'
        )->id;
    }

    public static function makeGroupByBreakpoints(AttachmentType $type, BreakpointEnum $breakpoint)
    {
        return sprintf('%s_%s', $type->value, $breakpoint->lowerName());
    }

    public static function generateAndLoadAttachment(
        int $width,
        int $height,
        ?string $group = null,
        string $name = '',
        string $bgColor = '#262626',
        string $textColor = '#fff'
    ): int {
        if (empty($name)) {
            $name = self::makeNameBySizes($width, $height);
        }

        $fakePlaceholderPath = self::generatePlaceholder($width, $height, $name, $bgColor, $textColor);

        return self::loadAttachment(
            $fakePlaceholderPath,
            self::makeFakeOriginalName($name),
            $group ?? 'fake'
        )->id;
    }

    public static function generatePlaceholder(
        int $width,
        int $height,
        string $name,
        string $bgColor = '#262626',
        string $textColor = '#fff'
    ): string {
        (new ImageGenerator(
            targetSize: $width.'x'.$height,
            fontSize: self::calculateFontSize($width, mb_strlen($name)),
            backgroundColorHex: $bgColor,
            textColorHex: $textColor
        )
        )->generate(
            $name,
            Storage::disk('fake')->path($name.'.png')
        );

        return Storage::disk('fake')->path($name.'.png');
    }

    public static function loadAttachment(string $path, string $originalName, ?string $group = null): Attachment
    {
        $file = new UploadedFile($path, $originalName);

        /** @var Attachment $attachment */
        $attachment = (new File($file, group: $group))->load();

        return $attachment;
    }

    private static function calculateFontSize(
        int $width,
        int $characters,
        int $minFontSize = 8,
        int $maxFontSize = 48
    ): int {
        // Расчитываем ширину одного символа
        $charWidth = $width * 0.9 / $characters;

        // Определяем оптимальный размер шрифта
        $fontSize = min(max($charWidth / 1.5, $minFontSize), $maxFontSize);

        return (int) round($fontSize);
    }

    private static function makeNameBySizes(int $width, int $height): string
    {
        return sprintf('%dx%d', $width, $height);
    }

    private static function makeFakeOriginalName(string $name): string
    {
        return sprintf('fake-%s.png', $name);
    }
}
