<?php

namespace TelegramBot\Api\Types;

use TelegramBot\Api\BaseType;
use TelegramBot\Api\TypeInterface;

/**
 * Class MessageGenerationStopped
 * This object describes an update about a user stopping message generation.
 *
 * @package TelegramBot\Api\Types
 */
class MessageGenerationStopped extends BaseType implements TypeInterface
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['chat', 'draft_id'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'chat' => Chat::class,
        'message_thread_id' => true,
        'draft_id' => true,
    ];

    /**
     * Chat in which the message is generated
     *
     * @var Chat
     */
    protected $chat;

    /**
     * Optional. Unique identifier of the message thread in which the message is generated
     *
     * @var int|null
     */
    protected $messageThreadId;

    /**
     * Unique identifier of the message draft which was stopped
     *
     * @var int
     */
    protected $draftId;

    /**
     * @return Chat
     */
    public function getChat()
    {
        return $this->chat;
    }

    /**
     * @param Chat $chat
     * @return void
     */
    public function setChat($chat)
    {
        $this->chat = $chat;
    }

    /**
     * @return int|null
     */
    public function getMessageThreadId()
    {
        return $this->messageThreadId;
    }

    /**
     * @param int|null $messageThreadId
     * @return void
     */
    public function setMessageThreadId($messageThreadId)
    {
        $this->messageThreadId = $messageThreadId;
    }

    /**
     * @return int
     */
    public function getDraftId()
    {
        return $this->draftId;
    }

    /**
     * @param int $draftId
     * @return void
     */
    public function setDraftId($draftId)
    {
        $this->draftId = $draftId;
    }
}
