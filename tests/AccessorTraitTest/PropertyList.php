<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;

/**
 * @property mixed $property
 */
class PropertyList implements HasAccessor
{
    use AccessorTrait;

    public mixed $public = null;
    protected mixed $protected = null;
    private mixed $private = null;
}
