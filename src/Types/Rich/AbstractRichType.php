<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\BaseType;

/**
 * Class AbstractRichType
 * Base class shared by every rich message type.
 *
 * A mapped field of a rich type may hold a scalar, a (nested) array or an object, because a {@see RichText}
 * is either a plain string, a list of rich texts or one of the RichText* entities. {@see BaseType::toJson()}
 * serializes all of them.
 *
 * @package TelegramBot\Api\Types\Rich
 */
abstract class AbstractRichType extends BaseType
{
}
