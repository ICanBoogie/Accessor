<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;

/**
 * @property-read string $property
 */
class ReadOnlyProtectedProperty implements HasAccessor
{
    use AccessorTrait;

    protected string $property = 'success';

    protected function get_property(): string
    {
        return $this->property;
    }
}
