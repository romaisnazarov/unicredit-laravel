<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Editor;

/**
 * Хелпер для работы с таблицами в редакторе
 *
 * Пример использования в Blade шаблонах:
 *
 * @php
 *     use Tech\Various\Content\Services\Editor\EditorTableHelper;
 *
 *     $cellClasses = EditorTableHelper::getCellClasses($col);
 *
 * @endphp
 *
 * <td {!! EditorTableHelper::getCellAttributesString($col, $block, $index) !!} @class($cellClasses)>...</td>
 */
final class EditorTableHelper
{
    /**
     * Получить атрибуты для ячейки таблицы
     */
    public static function getCellAttributes(array $col, array $block, int $index): array
    {
        $attributes = [];
        $styles = [];

        // Обработка colspan и rowspan
        if (isset($col['colspan']) && $col['colspan'] > 1) {
            $attributes['colspan'] = (string)$col['colspan'];
        }

        if (isset($col['rowspan']) && $col['rowspan'] > 1) {
            $attributes['rowspan'] = (string)$col['rowspan'];
        }

        // Обработка ширины колонки
        if (!empty($block['data']['colgroup'][$index]['width'])) {
            $styles[] = 'width: '.$block['data']['colgroup'][$index]['width'];
        }

        // Обработка цвета фона
        if (!empty($col['bgColor'])) {
            $styles[] = 'background-color: '.$col['bgColor'];
        }

        // Обработка выравнивания текста
        if (!empty($col['textAlign'])) {
            $styles[] = 'text-align: '.$col['textAlign'];
        }

        // Добавляем стили в атрибуты
        if (!empty($styles)) {
            $attributes['style'] = implode('; ', $styles);
        }

        return $attributes;
    }

    /**
     * Получить классы для ячейки таблицы
     */
    public static function getCellClasses(array $col): array
    {
        $classes = ['table__cell'];

        if (!empty($col['textAlign'])) {
            $classes[] = 'table__cell--'.$col['textAlign'];
        }

        return $classes;
    }

    /**
     * Получить строку атрибутов для ячейки таблицы
     */
    public static function getCellAttributesString(array $col, array $block, int $index): string
    {
        $attributes = self::getCellAttributes($col, $block, $index);

        $parts = [];
        foreach ($attributes as $key => $value) {
            if ($value !== null && $value !== '') {
                $parts[] = $key.'="'.htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8').'"';
            }
        }

        return implode(' ', $parts);
    }
}
