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
    public string $property = "value";

    /**
     * @return string[]
     */
    public function __sleep(): array
    {
        // @phpstan-ignore return.type (PHP ignores the keys, the union relies on them)
        return parent::__sleep() + [

            'property' => 'property'

        ];
    }

    protected function lazy_get_property(): string
    {
        return "lazy_value";
    }
}
