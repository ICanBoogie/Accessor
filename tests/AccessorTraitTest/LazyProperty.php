<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;

/**
 * @property mixed $property
 */
#[\AllowDynamicProperties]
class LazyProperty implements HasAccessor
{
    use AccessorTrait;

    protected function lazy_get_property(): string
    {
        return "success";
    }
}
