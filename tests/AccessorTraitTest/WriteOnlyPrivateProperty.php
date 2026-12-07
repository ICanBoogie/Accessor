<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\HasAccessor;

/**
 * @property-write string $property
 */
class WriteOnlyPrivateProperty implements HasAccessor
{
    use AccessorTrait;

    private ?string $property = null;

    protected function set_property(string $value): void
    {
        $this->property = $value;
    }

    public function check(): ?string
    {
        return $this->property;
    }
}
