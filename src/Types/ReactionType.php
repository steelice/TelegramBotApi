<?php

namespace TelegramBot\Api\Types;

use TelegramBot\Api\BaseType;
use TelegramBot\Api\TypeInterface;

/**
 * Class ReactionType
 * This object describes the type of a reaction. Currently, it can be one of
 * ReactionTypeEmoji, ReactionTypeCustomEmoji, ReactionTypePaid.
 *
 * Decoding the base class picks the concrete type by the `type` field. A type this library does not know yet
 * decodes to the base class itself (with just `type`), so a new reaction kind never breaks a whole update.
 *
 * @package TelegramBot\Api\Types
 */
class ReactionType extends BaseType implements TypeInterface
{
    /**
     * @var array<string, class-string<ReactionType>>
     */
    private const TYPES = [
        'emoji' => ReactionTypeEmoji::class,
        'custom_emoji' => ReactionTypeCustomEmoji::class,
        'paid' => ReactionTypePaid::class,
    ];

    protected static $requiredParams = ['type'];

    protected static $map = [
        'type' => true,
    ];

    /**
     * Type of the reaction
     *
     * @var string
     */
    protected $type;

    /**
     * Get the type of the reaction.
     *
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Set the type of the reaction.
     *
     * @param string $type
     */
    protected function setType($type)
    {
        $this->type = $type;
    }

    /**
     * @psalm-suppress MoreSpecificReturnType,LessSpecificReturnStatement
     */
    public static function fromResponse($data)
    {
        if (static::class === self::class) {
            self::validate($data);
            $class = self::TYPES[$data['type']] ?? null;
            if ($class !== null) {
                return $class::fromResponse($data);
            }
        }

        return parent::fromResponse($data);
    }
}
