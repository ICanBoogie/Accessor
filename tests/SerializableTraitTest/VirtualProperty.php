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
