<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;

#[\AllowDynamicProperties]
class UndefinedProperty implements HasAccessor
{
    use AccessorTrait;
}
