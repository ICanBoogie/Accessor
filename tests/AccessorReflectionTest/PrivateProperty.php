<?php

namespace Test\ICanBoogie\Accessor\AccessorReflectionTest;

use ICanBoogie\Accessor\AccessorTrait;

class PrivateProperty
{
    use AccessorTrait;

    public $public;
    protected $protected;
    private $private;
}
