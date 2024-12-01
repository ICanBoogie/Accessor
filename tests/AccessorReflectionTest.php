<?php

namespace Test\ICanBoogie\Accessor;

use ICanBoogie\Accessor\AccessorReflection;
use PHPUnit\Framework\TestCase;
use Test\ICanBoogie\Accessor\AccessorReflectionTest\FacadeProperty;
use Test\ICanBoogie\Accessor\AccessorReflectionTest\PrivateProperty;

class AccessorReflectionTest extends TestCase
{
    public function test_resolve_private_properties(): void
    {
        $a = new PrivateProperty();

        $properties = AccessorReflection::resolve_private_properties($a);

        $this->assertCount(1, $properties);
        $this->assertEquals('private', $properties[0]->name);

        $class_properties = AccessorReflection::resolve_private_properties(AccessorReflectionTest\PrivateProperty::class);

        $this->assertEquals($properties, $class_properties);
    }

    public function test_resolve_facade_properties(): void
    {
        $a = new FacadeProperty();

        // @phpstan-ignore-next-line
        $properties = AccessorReflection::resolve_facade_properties($a);

        $this->assertCount(1, $properties);
        $this->assertArrayHasKey('facade', $properties);
        $this->assertInstanceOf(\ReflectionProperty::class, $properties['facade']);

        $class_properties = AccessorReflection::resolve_facade_properties(AccessorReflectionTest\FacadeProperty::class);

        $this->assertEquals($properties, $class_properties);
    }
}
