<?php

namespace Test\ICanBoogie\Accessor\AccessorReflectionTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;

class FacadeProperty implements HasAccessor
{
    use AccessorTrait;

    private mixed $private = null;

    private mixed $facade = null;

    protected function set_facade(): void
    {
    }

    protected function get_facade(): void
    {
    }
}
