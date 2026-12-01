<?php

namespace TelegramBot\Api;

/**
 * Class BaseType
 * Base class for Telegram Types
 *
 * @package TelegramBot\Api
 */
abstract class BaseType
{
    /**
     * Array of required data params for type
     *
     * @var array
     */
    protected static $requiredParams = [];

    /**
     * Map of input data
     *
     * @var array
     */
    protected static $map = [];

    /**
     * Validate input data
     *
     * @param array $data
     *
     * @return bool
     *
     * @throws InvalidArgumentException
     */
    public static function validate($data)
    {
        if (count(array_intersect_key(array_flip(static::$requiredParams), $data)) === count(static::$requiredParams)) {
            return true;
        }

        $missingParams = implode(', ', array_diff(static::$requiredParams, array_keys($data)));
        throw new InvalidArgumentException(sprintf('%s Validation failed. Missing required parameters: %s', static::class, $missingParams));
    }

    /**
     * @param array $data
     * @return void
     */
    public function map($data)
    {
        foreach (static::$map as $key => $item) {
            if (!isset($data[$key])) {
                continue;
            }

            $method = 'set' . self::toCamelCase($key);

            if ($item === true) {
                if (is_array($data[$key]) && empty($data[$key])) {
                    continue;
                }

                $this->$method($data[$key]);
                continue;
            }

            // An empty JSON object is decoded to an empty array, so it must not be skipped here:
            // service messages and marker types such as ForumTopicClosed or DisabledButton carry no data at all.
            $this->$method($item::fromResponse($data[$key]));
        }
    }

    /**
     * @param string $str
     * @return string
     */
    protected static function toCamelCase($str)
    {
        return str_replace(' ', '', ucwords(str_replace('_', ' ', $str)));
    }

    /**
     * @param bool $inner
     * @return array|string
     */
    public function toJson($inner = false)
    {
        $output = [];

        foreach (array_keys(static::$map) as $key) {
            $property = lcfirst(self::toCamelCase($key));
            if (!is_null($this->$property)) {
                $output[$key] = self::encodeValue($this->$property);
            }
        }

        return $inner === false ? json_encode($output) : $output;
    }

    /**
     * Converts a field value to the data to be JSON-encoded.
     *
     * Arrays are walked recursively, so that objects nested at any depth, such as the rows of buttons
     * of a keyboard, are serialized with their own toJson() instead of ending up as empty JSON objects.
     * Scalars and objects without toJson() are returned as is.
     *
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

    /**
     * @param array $data
     * @return static
     * @throws InvalidArgumentException
     */
    public static function fromResponse($data)
    {
        self::validate($data);
        /** @psalm-suppress UnsafeInstantiation */
        $instance = new static();
        $instance->map($data);

        return $instance;
    }
}
