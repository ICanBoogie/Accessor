<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;

/**
 * @property mixed $value
 */
class DefaultProperty implements HasAccessor
{
    use AccessorTrait;

    public mixed $value = null;

    protected function get_value(): string
    {
        return "default-value";
    }
}
