<?php

namespace TelegramBot\Api\Types;

/**
 * Class ReactionTypePaid
 * The reaction is paid.
 *
 * @package TelegramBot\Api\Types
 */
class ReactionTypePaid extends ReactionType
{
    protected static $requiredParams = ['type'];

    protected static $map = [
        'type' => true,
    ];

    /**
     * Type of the reaction, always "paid"
     *
     * @var string
     */
    protected $type = 'paid';
}
