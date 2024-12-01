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

    public $seconds = 0;

    protected function set_minutes($minute)
    {
        $this->seconds = $minute * 60;
    }

    protected function get_minutes()
    {
        return $this->seconds / 60;
    }
}
