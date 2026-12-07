<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use ICanBoogie\Accessor\AccessorCamelTrait;

#[\AllowDynamicProperties]
class HasPropertyFixtureCamel
{
    use AccessorCamelTrait;

    public mixed $public = null;
    protected mixed $protected = null;
    private mixed $private = null;

    public mixed $unsetPublic = null;
    protected mixed $unsetProtected = null;
    private mixed $unsetPrivate = null;

    public function __construct()
    {
        unset($this->unsetPublic);
        unset($this->unsetProtected);
        unset($this->unsetPrivate);
    }

    protected function getReadonly(): void
    {
    }

    protected function lazyGetLazyReadonly(): void
    {
    }

    protected function setWriteonly(): void
    {
    }

    protected function lazySetLazyWriteonly(): void
    {
    }
}
