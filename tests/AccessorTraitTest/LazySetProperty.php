<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use ICanBoogie\Accessor\AccessorTrait;

class LazySetProperty
{
    use AccessorTrait;

    protected $property;

    protected function lazy_set_property($value)
    {
        return strtoupper($value);
    }

    protected function get_property()
    {
        return $this->property;
    }

    public function __constructor()
    {
        unset($this->property);
    }
}
