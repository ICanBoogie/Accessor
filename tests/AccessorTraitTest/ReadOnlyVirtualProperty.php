<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;

/**
 * @property-read string $property
 */
class ReadOnlyVirtualProperty implements HasAccessor
{
    use AccessorTrait;

    public $another_property;

    protected function get_property()
    {
        return $this->another_property;
    }
}
