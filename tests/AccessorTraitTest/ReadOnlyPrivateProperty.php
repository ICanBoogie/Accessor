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

    private $property = 'success';

    protected function get_property()
    {
        return $this->property;
    }
}
