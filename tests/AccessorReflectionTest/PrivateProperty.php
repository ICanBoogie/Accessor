<?php

namespace Test\ICanBoogie\Accessor\AccessorReflectionTest;

use ICanBoogie\Accessor\AccessorTrait;

class PrivateProperty
{
    use AccessorTrait;

    public mixed $public;
    protected mixed $protected;
    private mixed $private;
}
