<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;

/**
 * @property int $minutes
 */
class VirtualProperty implements HasAccessor
{
    use AccessorTrait;

    public int $seconds = 0;

    protected function set_minutes(int $minute): void
    {
        $this->seconds = $minute * 60;
    }

    protected function get_minutes(): int|float
    {
        return $this->seconds / 60;
    }
}
