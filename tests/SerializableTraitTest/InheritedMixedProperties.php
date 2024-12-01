<?php

namespace Test\ICanBoogie\Accessor\SerializableTraitTest;

class InheritedMixedProperties extends MixedProperties
{
    private $private = 'private';
    private $private_with_getter = 'private_with_getter';
    private $private_with_setter = 'private_with_setter';
    private $private_with_getter_and_setter = 'private_with_getter_and_setter';
    private $private_with_lazy_getter = 'private_with_lazy_getter';

    protected function get_private_with_getter()
    {
        return 'VALUE: private_with_getter';
    }

    protected function set_private_with_setter()
    {
    }

    protected function get_private_with_getter_and_setter()
    {
        return 'VALUE: private_with_getter';
    }

    protected function set_private_with_getter_and_setter()
    {
    }

    protected function lazy_get_private_with_lazy_getter()
    {
        return 'VALUE: private_with_lazy_getter';
    }
}
