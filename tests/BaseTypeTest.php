<?php

namespace TelegramBot\Api\Test;

use PHPUnit\Framework\TestCase;
use TelegramBot\Api\BaseType;
use TelegramBot\Api\InvalidArgumentException;

class BaseTypeTest extends TestCase
{
    public function testValidate()
    {
        $this->assertTrue(TestBaseType::validate(['test1' => 1, 'test2' => 2, 'test3' => 3]));
    }

    public function testValidateFail()
    {
        $this->expectException(InvalidArgumentException::class);

        $this->assertTrue(TestBaseType::validate(['test1' => 1]));
    }

    public function testToJsonSerializesObjectsNestedInArraysAtAnyDepth()
    {
        $type = new TestSerializableType('root', [
            'single' => new TestSerializableType('a'),
            'rows' => [[new TestSerializableType('b'), 'scalar'], [new TestSerializableType('c', [1, 2])]],
        ]);

        $this->assertSame([
            'name' => 'root',
            'items' => [
                'single' => ['name' => 'a'],
                'rows' => [[['name' => 'b'], 'scalar'], [['name' => 'c', 'items' => [1, 2]]]],
            ],
        ], $type->toJson(true));
        $this->assertSame(
            '{"name":"root","items":{"single":{"name":"a"},"rows":[[{"name":"b"},"scalar"],[{"name":"c","items":[1,2]}]]}}',
            $type->toJson()
        );
    }

    public function testToJsonSerializesObjectInScalarMappedField()
    {
        $type = new TestSerializableType('root', null, new TestSerializableType('child'));

        $this->assertSame(['name' => 'root', 'child' => ['name' => 'child']], $type->toJson(true));
    }

    public function testToJsonKeepsObjectsWithoutToJsonAndSkipsNulls()
    {
        $marker = new \stdClass();
        $type = new TestSerializableType(null, [$marker, null, false, 0, '']);

        $this->assertSame(['items' => [$marker, null, false, 0, '']], $type->toJson(true));
        $this->assertSame('{"items":[{},null,false,0,""]}', $type->toJson());
    }
}

class TestBaseType extends BaseType
{
    protected static $requiredParams = ['test1', 'test2'];
}

class TestSerializableType extends BaseType
{
    protected static $map = [
        'name' => true,
        'items' => true,
        'child' => true,
    ];

    protected $name;

    protected $items;

    protected $child;

    public function __construct($name = null, $items = null, $child = null)
    {
        $this->name = $name;
        $this->items = $items;
        $this->child = $child;
    }
}
