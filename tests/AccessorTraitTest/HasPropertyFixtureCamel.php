<?php

namespace Test\ICanBoogie\Accessor\AccessorTraitTest;

use ICanBoogie\Accessor\AccessorCamelTrait;

#[\AllowDynamicProperties]
class HasPropertyFixtureCamel
{
    use AccessorCamelTrait;

    public $public;
    protected $protected;
    private $private;

    public $unsetPublic;
    protected $unsetProtected;
    private $unsetPrivate;

    public function __construct()
    {
        unset($this->unsetPublic);
        unset($this->unsetProtected);
        unset($this->unsetPrivate);
    }

    protected function getReadonly()
    {
    }

    protected function lazyGetLazyReadonly()
    {
    }

    protected function setWriteonly()
    {
    }

    protected function lazySetLazyWriteonly()
    {
    }
}
