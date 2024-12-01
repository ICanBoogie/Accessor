<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;

/**
 * @property-write string $property
 */
class WriteOnlyProtectedProperty implements HasAccessor
{
    use AccessorTrait;

    protected $property;

    protected function set_property($value)
    {
        $this->property = $value;
    }

    public function check()
    {
        return $this->property;
    }
}
