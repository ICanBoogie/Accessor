<?php

namespace ICanBoogie\Accessor;

use ICanBoogie\PropertyNotDefined;
use ICanBoogie\PropertyNotReadable;
use ICanBoogie\PropertyNotWritable;
use ReflectionException;

/**
 * Interface for classes implementing the accessor pattern.
 */
interface HasAccessor
{
    public const ACCESSOR_TYPE_GETTER = "get";
    public const ACCESSOR_TYPE_SETTER = "set";
    public const ACCESSOR_IS_LAZY = 'lazy';
    public const ACCESSOR_IS_NOT_LAZY = '';

    /**
     * Formats an accessor method name.
     *
     * @param string $type One of {@see ACCESSOR_TYPE_GETTER} and {@see ACCESSOR_TYPE_SETTER}.
     * @param string $lazy One of {@see ACCESSOR_IS_NOT_LAZY} and {@see ACCESSOR_IS_LAZY}.
     * Defaults to {@see ACCESSOR_IS_NOT_LAZY}.
     */
    public static function accessor_format(
        string $property,
        string $type,
        string $lazy = self::ACCESSOR_IS_NOT_LAZY
    ): string;

    /**
     * Returns the value of a property.
     *
     * @throws PropertyNotDefined when the property is not defined.
     * @throws PropertyNotReadable when the property is not accessible or is write-only
     * (the property is not defined and only a setter is available).
     * @throws ReflectionException
     */
    public function __get(string $property): mixed;

    /**
     * Sets the value of a property.
     *
     * @throws PropertyNotWritable when the property doesn't exist, has no lazy
     * getter and is not public; or when only a getter is implemented.
     */
    public function __set(string $property, mixed $value): void;

    /**
     * Whether an object has a property.
     *
     * The property can be defined by the class or handled by a getter or setter, or both.
     */
    public function has_property(string $property): bool;

    /**
     * Whether an object has a method.
     */
    public function has_method(string $method): bool;
}
