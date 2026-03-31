<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Editor;

final class EditorBlockHelper
{
    /**
     * Получить ID якоря из блока
     */
    public static function getAnchorId(array $block): ?string
    {
        $anchorId = data_get($block, 'tunes.anchorTune.id');
        return is_string($anchorId) ? $anchorId : null;
    }

    /**
     * Получить класс типа параграфа
     */
    public static function getParagraphTypeClass(array $block): ?string
    {
        $typeClass = data_get($block, 'tunes.paragraphType.typeClassName');
        return is_string($typeClass) ? $typeClass : null;
    }

    /**
     * Получить класс прозрачности
     */
    public static function getOpacityClass(array $block): ?string
    {
        $opacityClass = data_get($block, 'tunes.opacityTune.opacityClass');
        return is_string($opacityClass) ? $opacityClass : null;
    }

    /**
     * Получить класс типа таблицы
     */
    public static function getTableTypeClass(array $block, string $default = 'table'): string
    {
        $typeClass = data_get($block, 'tunes.tableTypeTune.typeClassName');
        return is_string($typeClass) && !empty($typeClass) ? $typeClass : $default;
    }

    /**
     * Получить массив классов для параграфа
     */
    public static function getParagraphClasses(array $block): array
    {
        return array_filter([
            self::getParagraphTypeClass($block),
            self::getOpacityClass($block),
        ]);
    }

    /**
     * Проверка текста на tippy для корректного отображения tooltip
     */
    public static function editorTextOrTippy($data)
    {
        return str_contains($data, 'tippy-wrapper')
            ? $data
            : html_entity_decode($data);
    }

    /**
     * Получить данные по отступам
     */
    public static function marginClasses(array $block): string
    {
        $marginValue = data_get($block, 'tunes.marginTune.value', '');
        $mode = data_get($block, 'tunes.marginTune.mode', '');

        $marginType = match ($mode) {
            'top' => 'mt-',
            'bottom' => 'mb-',
            'both' => 'my-',
            default => ''
        };

        return $marginType.$marginValue;
    }
}
