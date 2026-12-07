<?php

namespace Test\ICanBoogie\Accessor\SerializableTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;
use ICanBoogie\Accessor\SerializableTrait;

class A implements HasAccessor
{
    use AccessorTrait;
    use SerializableTrait;
}

/**
 * @property int $minutes
 */
class PropertyWithGetter extends A
{
    public string $property = "value";

    protected function lazy_get_property(): string
    {
        return "lazy_value";
    }
}
