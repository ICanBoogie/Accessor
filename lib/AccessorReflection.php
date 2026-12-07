<?php

namespace ICanBoogie\Accessor;

use Closure;
use ReflectionClass;
use ReflectionException;
use ReflectionProperty;

use function array_merge;
use function get_class;
use function is_object;
use function method_exists;

/**
 * Provides methods to reflect on accessor.
 */
final class AccessorReflection
{
    /**
     * @var array<class-string, ReflectionProperty[]>
     */
    private static array $private_properties_cache = [];

    /**
     * @var array<class-string, ReflectionProperty[]>
     */
    private static array $facade_properties_cache = [];

    /**
     * @param object|class-string $reference
     *
     * @return class-string
     */
    private static function resolve_reference(object|string $reference): string
    {
        if (is_object($reference)) {
            return $reference::class;
        }

        return $reference;
    }

    /**
     * Returns the private properties defined by the reference, this includes the private
     * properties defined by the whole class inheritance.
     *
     * @param object|class-string $reference Class name or instance.
     *
     * @return ReflectionProperty[]
     *
     * @throws ReflectionException
     */
    public static function resolve_private_properties(object|string $reference): array
    {
        $reference = self::resolve_reference($reference);
        $cached = &self::$private_properties_cache[$reference];

        if ($cached) {
            return $cached;
        }

        $private_properties = [];
        $class_reflection = new ReflectionClass($reference);

        while ($class_reflection) {
            $private_properties[] = $class_reflection->getProperties(ReflectionProperty::IS_PRIVATE);
            $class_reflection = $class_reflection->getParentClass();
        }

        return $cached = array_merge(...$private_properties);
    }

    /**
     * Returns the façade properties implemented by the specified reference.
     *
     * A façade property is a combination of a private property with the corresponding volatile
     * getter and setter.
     *
     * @param class-string|HasAccessor $reference Class name or instance implementing {@see HasAccessor}.
     *
     * @return ReflectionProperty[]
     *
     * @throws ReflectionException
     */
    public static function resolve_facade_properties(object|string $reference): array
    {
        $reference = self::resolve_reference($reference);
        $facade_properties = &self::$facade_properties_cache[$reference];

        if ($facade_properties) {
            return $facade_properties;
        }

        $facade_properties = [];
        /** @var Closure(string, string): string $format */
        // @phpstan-ignore callable.nonCallable (classes using the traits don't have to implement HasAccessor)
        $format = [ $reference, 'accessor_format' ](...);

        foreach (self::resolve_private_properties($reference) as $property) {
            $name = $property->name;

            if (
                !method_exists($reference, $format($name, HasAccessor::ACCESSOR_TYPE_GETTER))
                || !method_exists($reference, $format($name, HasAccessor::ACCESSOR_TYPE_SETTER))
            ) {
                continue;
            }

            $facade_properties[$name] = $property;
        }

        return $facade_properties;
    }
}
