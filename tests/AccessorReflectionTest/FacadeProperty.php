<?php

namespace Test\ICanBoogie\Accessor\AccessorReflectionTest;

use ICanBoogie\Accessor\AccessorTrait;

class FacadeProperty
{
    use AccessorTrait;

    private $private;

    private $facade;

    protected function set_facade()
    {
    }

    protected function get_facade()
    {
    }
}
