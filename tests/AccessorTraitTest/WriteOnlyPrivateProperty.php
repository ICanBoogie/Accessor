<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;

/**
 * @property-write string $property
 */
class WriteOnlyPrivateProperty implements HasAccessor
{
    use AccessorTrait;

    private $property;

    protected function set_property($value)
    {
        $this->property = $value;
    }

    public function check()
    {
        return $this->property;
    }
}
