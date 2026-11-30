<?php

namespace TelegramBot\Api\Types\Inline;

use TelegramBot\Api\BaseType;

class InlineKeyboardMarkup extends BaseType
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['inline_keyboard'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'inline_keyboard' => true,
        'force_reply' => true,
    ];

    /**
     * Array of button rows, each represented by an Array of InlineKeyboardButton objects
     * Array of Array of InlineKeyboardButton
     *
     * @var array
     */
    protected $inlineKeyboard;

    /**
     * Optional. Pass True to force a reply from the user
     *
     * @var bool|null
     */
    protected $forceReply;

    /**
     * @param array $inlineKeyboard
     * @param bool|null $forceReply
     */
    public function __construct($inlineKeyboard = [], $forceReply = null)
    {
        $this->inlineKeyboard = $inlineKeyboard;
        $this->forceReply = $forceReply;
    }

    /**
     * @return array
     */
    public function getInlineKeyboard()
    {
        return $this->inlineKeyboard;
    }

    /**
     * @param array $inlineKeyboard
     *
     * @return void
     */
    public function setInlineKeyboard($inlineKeyboard)
    {
        $this->inlineKeyboard = $inlineKeyboard;
    }

    /**
     * @return bool|null
     */
    public function getForceReply()
    {
        return $this->forceReply;
    }

    /**
     * @param bool|null $forceReply
     *
     * @return void
     */
    public function setForceReply($forceReply)
    {
        $this->forceReply = $forceReply;
    }
}
