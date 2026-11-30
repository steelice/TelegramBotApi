<?php

namespace TelegramBot\Api\Types;

use TelegramBot\Api\BaseType;
use TelegramBot\Api\TypeInterface;

/**
 * Class CommunityChatAdded
 * Describes a service message about a chat or a bot being added to a community.
 *
 * @package TelegramBot\Api\Types
 */
class CommunityChatAdded extends BaseType implements TypeInterface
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
     * The new community to which the chat or the bot belongs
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
