<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use ICanBoogie\Accessor\AccessorTrait;

#[\AllowDynamicProperties]
class HasPropertyFixture
{
    use AccessorTrait;

    public mixed $public = null;
    protected mixed $protected = null;
    private mixed $private = null;

    public mixed $unset_public = null;
    protected mixed $unset_protected = null;
    private mixed $unset_private = null;

    public function __construct()
    {
        unset($this->unset_public);
        unset($this->unset_protected);
        unset($this->unset_private);
    }

    protected function get_readonly(): void
    {
    }

    protected function lazy_get_lazy_readonly(): void
    {
    }

    protected function set_writeonly(): void
    {
    }

    protected function lazy_set_lazy_writeonly(): void
    {
    }
}
