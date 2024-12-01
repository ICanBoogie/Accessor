<?php

namespace Test\ICanBoogie\Accessor\AccessorReflectionTest;

use ICanBoogie\Accessor\AccessorTrait;

class FacadeProperty
{
    use AccessorTrait;

    private mixed $private;

    private mixed $facade;

    protected function set_facade(): void
    {
    }

    protected function get_facade()
    {
    }
}
