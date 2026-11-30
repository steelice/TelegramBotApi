<?php

namespace TelegramBot\Api\Types\Inline\InputMessageContent;

use TelegramBot\Api\TypeInterface;
use TelegramBot\Api\Types\Inline\InputMessageContent;
use TelegramBot\Api\Types\Rich\InputRichMessage;

/**
 * Class Rich
 * @see https://core.telegram.org/bots/api#inputrichmessagecontent
 * Represents the content of a rich message to be sent as the result of an inline query.
 *
 * @package TelegramBot\Api\Types\Inline\InputMessageContent
 */
class Rich extends InputMessageContent implements TypeInterface
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['rich_message'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'rich_message' => InputRichMessage::class,
    ];

    /**
     * The message to be sent. Only previously uploaded files may be used in the message.
     *
     * @var InputRichMessage
     */
    protected $richMessage;

    /**
     * @param InputRichMessage|null $richMessage
     */
    public function __construct($richMessage = null)
    {
        if (null !== $richMessage) {
            $this->richMessage = $richMessage;
        }
    }

    /**
     * @return InputRichMessage
     */
    public function getRichMessage()
    {
        return $this->richMessage;
    }

    /**
     * @param InputRichMessage $richMessage
     * @return void
     */
    public function setRichMessage($richMessage)
    {
        $this->richMessage = $richMessage;
    }
}
