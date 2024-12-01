<?php

namespace ICanBoogie\Accessor;

/**
 * An accessor trait using camel casing.
 */
trait AccessorCamelTrait
{
    use AccessorTrait;
    use FormatAsCamel {
        FormatAsCamel::accessor_format insteadof AccessorTrait;
    }
}
