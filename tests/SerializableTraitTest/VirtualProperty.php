<?php

namespace Test\ICanBoogie\Accessor\SerializableTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;
use ICanBoogie\Accessor\SerializableTrait;

/**
 * @property int $minutes
 */
class VirtualProperty implements HasAccessor
{
    use AccessorTrait;
    use SerializableTrait;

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
