<?php

namespace Test\ICanBoogie\Accessor\SerializableTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\SerializableTrait;

class MixedProperties
{
    use AccessorTrait;
    use SerializableTrait;

    public string $public = 'public';
    public string $public_with_lazy_getter = 'public_with_lazy_getter';

    protected function lazy_get_public_with_lazy_getter(): string
    {
        return 'VALUE: public_with_lazy_getter';
    }

    protected string $protected = 'protected';
    protected string $protected_with_getter = 'protected_with_getter';
    protected string $protected_with_setter = 'protected_with_setter';
    protected string $protected_with_getter_and_setter = 'protected_with_getter_and_setter';
    protected string $protected_with_lazy_getter = 'protected_with_lazy_getter';

    protected function get_protected_with_getter(): string
    {
        return 'VALUE: protected_with_getter';
    }

    protected function set_protected_with_setter(): void
    {
    }

    protected function get_protected_with_getter_and_setter(): string
    {
        return 'VALUE: protected_with_getter';
    }

    protected function set_protected_with_getter_and_setter(): void
    {
    }

    protected function lazy_get_protected_with_lazy_getter(): string
    {
        return 'VALUE: protected_with_lazy_getter';
    }
}
