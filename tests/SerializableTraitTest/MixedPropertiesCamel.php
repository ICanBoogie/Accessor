<?php

namespace Test\ICanBoogie\Accessor\SerializableTraitTest;

use ICanBoogie\Accessor\AccessorTrait;
use ICanBoogie\Accessor\AccessorCamelTrait;
use ICanBoogie\Accessor\SerializableTrait;

class MixedPropertiesCamel
{
    use AccessorCamelTrait;
    use SerializableTrait;

    public string $public = 'public';
    public string $publicWithLazyGetter = 'publicWithLazyGetter';

    protected function lazyGetPublicWithLazyGetter(): string
    {
        return 'VALUE: publicWithLazyGetter';
    }

    protected string $protected = 'protected';
    protected string $protectedWithGetter = 'protectedWithGetter';
    protected string $protectedWithSetter = 'protectedWithSetter';
    protected string $protectedWithGetterAndSetter = 'protectedWithGetterAndSetter';
    protected string $protectedWithLazyGetter = 'protectedWithLazyGetter';

    protected function getProtectedWithGetter(): string
    {
        return 'VALUE: protectedWithGetter';
    }

    protected function setProtectedWithSetter(): void
    {
    }

    protected function getProtectedWithGetterAndSetter(): string
    {
        return 'VALUE: protectedWithGetter';
    }

    protected function setProtectedWithGetterAndSetter(): void
    {
    }

    protected function lazyGetProtectedWithLazyGetter(): string
    {
        return 'VALUE: protectedWithLazyGetter';
    }
}
