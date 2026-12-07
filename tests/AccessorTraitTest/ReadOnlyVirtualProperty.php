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

    public ?string $another_property = null;

    protected function get_property(): ?string
    {
        return $this->another_property;
    }
}
