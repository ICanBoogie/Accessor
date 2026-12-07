<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;

class UnsetPublicProperty implements HasAccessor
{
    use AccessorTrait;

    public mixed $property = null;
}
