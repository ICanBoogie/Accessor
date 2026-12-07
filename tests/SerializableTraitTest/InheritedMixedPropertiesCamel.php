<?php

namespace Test\ICanBoogie\Accessor\SerializableTraitTest;

class InheritedMixedPropertiesCamel extends MixedPropertiesCamel
{
    private string $private = 'private';
    private string $privateWithGetter = 'privateWithGetter';
    private string $privateWithSetter = 'privateWithSetter';
    private string $privateWithGetterAndSetter = 'privateWithGetterAndSetter';
    private string $privateWithLazyGetter = 'privateWithLazyGetter';

    protected function getPrivateWithGetter(): string
    {
        return 'VALUE: privateWithGetter';
    }

    protected function setPrivateWithSetter(): void
    {
    }

    protected function getPrivateWithGetterAndSetter(): string
    {
        return 'VALUE: privateWithGetter';
    }

    protected function setPrivateWithGetterAndSetter(): void
    {
    }

    protected function lazyGetPrivateWithLazyGetter(): string
    {
        return 'VALUE: privateWithLazyGetter';
    }
}
