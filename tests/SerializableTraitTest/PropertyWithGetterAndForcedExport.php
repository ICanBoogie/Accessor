<?php

namespace Test\ICanBoogie\Accessor\SerializableTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;
use ICanBoogie\Accessor\SerializableTrait;

class B implements HasAccessor
{
    use AccessorTrait;
    use SerializableTrait;
}

/**
 * @property int $minutes
 */
class PropertyWithGetterAndForcedExport extends B
{
    public $property = "value";

    public function __sleep()
    {
        return parent::__sleep() + [

            'property' => 'property'

        ];
    }

    protected function lazy_get_property()
    {
        return "lazy_value";
    }
}
