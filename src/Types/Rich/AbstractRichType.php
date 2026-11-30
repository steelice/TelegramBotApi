<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\BaseType;

/**
 * Class AbstractRichType
 * Base class shared by every rich message type.
 *
 * It differs from {@see BaseType} in the way values are serialized: a mapped field may hold a scalar,
 * a (nested) array or an object, because a {@see RichText} is either a plain string, a list of rich
 * texts or one of the RichText* entities.
 *
 * @package TelegramBot\Api\Types\Rich
 */
abstract class AbstractRichType extends BaseType
{
    /**
     * {@inheritdoc}
     *
     * @param bool $inner
     * @return array|string
     */
    public function toJson($inner = false)
    {
        $output = [];

        foreach (static::$map as $key => $item) {
            $property = lcfirst(self::toCamelCase($key));

            if (null === $this->$property) {
                continue;
            }

            $output[$key] = self::encodeValue($this->$property);
        }

        return $inner === false ? json_encode($output) : $output;
    }

    /**
     * @param mixed $value
     * @return mixed
     */
    protected static function encodeValue($value)
    {
        if (is_array($value)) {
            return array_map(
                /**
                 * @param mixed $item
                 * @return mixed
                 */
                static function ($item) {
                    return self::encodeValue($item);
                },
                $value
            );
        }

        if (is_object($value) && method_exists($value, 'toJson')) {
            return $value->toJson(true);
        }

        return $value;
    }
}
