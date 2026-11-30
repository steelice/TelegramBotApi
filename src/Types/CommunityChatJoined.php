<?php

namespace TelegramBot\Api\Types;

use TelegramBot\Api\BaseType;
use TelegramBot\Api\TypeInterface;

/**
 * Class CommunityChatJoined
 * Describes a service message about a chat being joined by a user from a community.
 *
 * @package TelegramBot\Api\Types
 */
class CommunityChatJoined extends BaseType implements TypeInterface
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['community'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'community' => Community::class,
    ];

    /**
     * The community from which the chat was joined
     *
     * @var Community
     */
    protected $community;

    /**
     * @return Community
     */
    public function getCommunity()
    {
        return $this->community;
    }

    /**
     * @param Community $community
     * @return void
     */
    public function setCommunity($community)
    {
        $this->community = $community;
    }
}
