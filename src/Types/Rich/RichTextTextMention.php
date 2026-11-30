<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\Types\User;

/**
 * Class RichTextTextMention
 * A mention of a Telegram user by their identifier.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichTextTextMention extends RichText
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'text', 'user'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'text' => RichText::class,
        'user' => User::class,
    ];

    /**
     * Type of the rich text, always “text_mention”
     *
     * @var string
     */
    protected $type = 'text_mention';

    /**
     * The text
     *
     * @var string|array|RichText
     */
    protected $text;

    /**
     * The mentioned user
     *
     * @var User
     */
    protected $user;

    /**
     * @param string|array|RichText|null $text
     * @param User|null $user
     */
    public function __construct($text = null, $user = null)
    {
        if (null !== $text) {
            $this->text = $text;
        }

        if (null !== $user) {
            $this->user = $user;
        }
    }

    /**
     * @return string|array|RichText
     */
    public function getText()
    {
        return $this->text;
    }

    /**
     * @param string|array|RichText $text
     * @return void
     */
    public function setText($text)
    {
        $this->text = $text;
    }

    /**
     * @return User
     */
    public function getUser()
    {
        return $this->user;
    }

    /**
     * @param User $user
     * @return void
     */
    public function setUser($user)
    {
        $this->user = $user;
    }
}
