<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;

/**
 * @property string $value
 */
class DefaultProperty implements HasAccessor
{
    use AccessorTrait;

    public $value;

    protected function get_value(): string
    {
        return "default-value";
    }
}
