<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;

/**
 * @property-read string $property
 */
class ReadOnlyPrivateProperty implements HasAccessor
{
    use AccessorTrait;

    private string $property = 'success';

    protected function get_property(): string
    {
        return $this->property;
    }
}
