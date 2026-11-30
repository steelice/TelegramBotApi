<?php

namespace TelegramBot\Api\Types;

use TelegramBot\Api\BaseType;
use TelegramBot\Api\TypeInterface;

/**
 * Class DisabledButton
 * This object represents a disabled button which does nothing. Currently holds no information.
 *
 * @package TelegramBot\Api\Types
 */
class DisabledButton extends BaseType implements TypeInterface
{
    /**
     * The button carries no data, so it must be serialized as an empty JSON object instead of an empty array.
     *
     * @param bool $inner
     * @return \stdClass|string
     *
     * @psalm-suppress ImplementedReturnTypeMismatch
     */
    public function toJson($inner = false)
    {
        return $inner === false ? '{}' : new \stdClass();
    }
}
