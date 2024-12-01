<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;

/**
 * @property-write string $property
 */
class WriteOnlyVirtualProperty implements HasAccessor
{
    use AccessorTrait;

    public $another_property;

    protected function set_property($value)
    {
        $this->another_property = $value;
    }
}
