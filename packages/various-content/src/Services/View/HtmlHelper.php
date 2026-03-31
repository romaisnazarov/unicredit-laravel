<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\View;

use Tech\Various\Content\Enums\Classes\BreakpointType;

enum HtmlHelper: int
{
    public static function getClassesByDotPosition(array $allClasses, string $position): string
    {
        $positionClassData = data_get($allClasses, $position);

        if ($positionClassData === null) {
            return '';
        }

        $positionClassData = array_filter($positionClassData, static fn ($item) => $item !== null);

        $hasSubArray = count(array_filter($positionClassData, 'is_array')) > 0;
        if ($hasSubArray) {
            $result = [];
            foreach ($positionClassData as $classData) {
                $result[] = self::getClassesFromClassByBreakpointArray($classData);
            }

            return self::collectClasses($result);
        }

        return self::getClassesFromClassByBreakpointArray($positionClassData);
    }

    /**
     * @param list<string> $allClasses
     */
    private static function collectClasses(array $allClasses): string
    {
        return implode(' ', $allClasses);
    }

    private static function getClassesFromClassByBreakpointArray(array $array): string
    {
        $result = [];

        foreach ($array as $breakpoint => $class) {
            if (empty($class)) {
                continue;
            }

            $breakpointCase = BreakpointType::tryFrom($breakpoint);
            if ($breakpointCase === null) {
                $result[] = $class;
                continue;
            }

            $result[] = $class.$breakpointCase->withPrefix();
        }

        return implode(' ', $result);
    }
}
