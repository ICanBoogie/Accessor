<?php

namespace Test\ICanBoogie\Accessor\AccessorReflectionTest;

use ICanBoogie\Accessor\AccessorTrait;

class PrivateProperty
{
    use AccessorTrait;

    public mixed $public = null;
    protected mixed $protected = null;
    private mixed $private = null;
}
