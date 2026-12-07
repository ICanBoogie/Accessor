<?php

namespace Test\ICanBoogie\Accessor\SerializableTraitTest;

class InheritedMixedProperties extends MixedProperties
{
    private string $private = 'private';
    private string $private_with_getter = 'private_with_getter';
    private string $private_with_setter = 'private_with_setter';
    private string $private_with_getter_and_setter = 'private_with_getter_and_setter';
    private string $private_with_lazy_getter = 'private_with_lazy_getter';

    protected function get_private_with_getter(): string
    {
        return 'VALUE: private_with_getter';
    }

    protected function set_private_with_setter(): void
    {
    }

    protected function get_private_with_getter_and_setter(): string
    {
        return 'VALUE: private_with_getter';
    }

    protected function set_private_with_getter_and_setter(): void
    {
    }

    protected function lazy_get_private_with_lazy_getter(): string
    {
        return 'VALUE: private_with_lazy_getter';
    }
}
