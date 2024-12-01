<?php

namespace ICanBoogie\Accessor;

/**
 * Formats accessor method using snake case.
 */
trait FormatAsSnake
{
    public static function accessor_format(
        string $property,
        string $type,
        string $lazy = HasAccessor::ACCESSOR_IS_NOT_LAZY
    ): string {
        return ($lazy ? $lazy . '_' : '') . $type . '_' . $property;
    }
}
