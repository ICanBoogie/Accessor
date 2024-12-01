<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;

/**
 * @property-write string $another_property
 */
class WriteOnlyVirtualProperty implements HasAccessor
{
    use AccessorTrait;

    public string $another_property;

    protected function set_property(string $value): void
    {
        $this->another_property = $value;
    }
}
