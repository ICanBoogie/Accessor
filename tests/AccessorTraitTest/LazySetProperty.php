<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use ICanBoogie\Accessor\AccessorTrait;

class LazySetProperty
{
    use AccessorTrait;

    protected string $property;

    protected function lazy_set_property(string $value): string
    {
        return strtoupper($value);
    }

    protected function get_property(): string
    {
        return $this->property;
    }

    public function __constructor(): void
    {
        unset($this->property);
    }
}
