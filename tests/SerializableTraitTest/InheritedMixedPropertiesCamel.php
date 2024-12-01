<?php

namespace Test\ICanBoogie\Accessor\SerializableTraitTest;

class InheritedMixedPropertiesCamel extends MixedPropertiesCamel
{
    private $private = 'private';
    private $privateWithGetter = 'privateWithGetter';
    private $privateWithSetter = 'privateWithSetter';
    private $privateWithGetterAndSetter = 'privateWithGetterAndSetter';
    private $privateWithLazyGetter = 'privateWithLazyGetter';

    protected function getPrivateWithGetter()
    {
        return 'VALUE: privateWithGetter';
    }

    protected function setPrivateWithSetter()
    {
    }

    protected function getPrivateWithGetterAndSetter()
    {
        return 'VALUE: privateWithGetter';
    }

    protected function setPrivateWithGetterAndSetter()
    {
    }

    protected function lazyGetPrivateWithLazyGetter()
    {
        return 'VALUE: privateWithLazyGetter';
    }
}
