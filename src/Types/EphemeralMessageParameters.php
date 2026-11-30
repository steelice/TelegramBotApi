<?php

namespace TelegramBot\Api\Types;

use TelegramBot\Api\BaseType;
use TelegramBot\Api\TypeInterface;

/**
 * Class EphemeralMessageParameters
 * Describes the parameters of an ephemeral message to send.
 *
 * @package TelegramBot\Api\Types
 */
class EphemeralMessageParameters extends BaseType implements TypeInterface
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['receiver_user_id'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'receiver_user_id' => true,
        'callback_query_id' => true,
        'replace_callback_query_message' => true,
    ];

    /**
     * Identifier of the user who will receive the message. It is not guaranteed that the user will receive
     * the message, especially if they are offline.
     *
     * @var int
     */
    protected $receiverUserId;

    /**
     * Optional. Identifier of the callback query which triggered the message, if any
     *
     * @var string|null
     */
    protected $callbackQueryId;

    /**
     * Optional. Pass True if the ephemeral message must be shown in place of the original message.
     * Must be False for callback queries from ephemeral messages, which must be edited using regular
     * editEphemeralMessage… methods.
     *
     * @var bool|null
     */
    protected $replaceCallbackQueryMessage;

    /**
     * @param int|null $receiverUserId
     * @param string|null $callbackQueryId
     * @param bool|null $replaceCallbackQueryMessage
     */
    public function __construct($receiverUserId = null, $callbackQueryId = null, $replaceCallbackQueryMessage = null)
    {
        if (null !== $receiverUserId) {
            $this->receiverUserId = $receiverUserId;
        }

        $this->callbackQueryId = $callbackQueryId;
        $this->replaceCallbackQueryMessage = $replaceCallbackQueryMessage;
    }

    /**
     * @return int
     */
    public function getReceiverUserId()
    {
        return $this->receiverUserId;
    }

    /**
     * @param int $receiverUserId
     * @return void
     */
    public function setReceiverUserId($receiverUserId)
    {
        $this->receiverUserId = $receiverUserId;
    }

    /**
     * @return string|null
     */
    public function getCallbackQueryId()
    {
        return $this->callbackQueryId;
    }

    /**
     * @param string|null $callbackQueryId
     * @return void
     */
    public function setCallbackQueryId($callbackQueryId)
    {
        $this->callbackQueryId = $callbackQueryId;
    }

    /**
     * @return bool|null
     */
    public function getReplaceCallbackQueryMessage()
    {
        return $this->replaceCallbackQueryMessage;
    }

    /**
     * @param bool|null $replaceCallbackQueryMessage
     * @return void
     */
    public function setReplaceCallbackQueryMessage($replaceCallbackQueryMessage)
    {
        $this->replaceCallbackQueryMessage = $replaceCallbackQueryMessage;
    }
}
