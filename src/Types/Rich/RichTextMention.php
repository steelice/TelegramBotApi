<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class RichTextMention
 * A mention by a username.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichTextMention extends RichText
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'text', 'username'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'text' => RichText::class,
        'username' => true,
    ];

    /**
     * Type of the rich text, always “mention”
     *
     * @var string
     */
    protected $type = 'mention';

    /**
     * The text
     *
     * @var string|array|RichText
     */
    protected $text;

    /**
     * The username
     *
     * @var string
     */
    protected $username;

    /**
     * @param string|array|RichText|null $text
     * @param string|null $username
     */
    public function __construct($text = null, $username = null)
    {
        if (null !== $text) {
            $this->text = $text;
        }

        if (null !== $username) {
            $this->username = $username;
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
     * @return string
     */
    public function getUsername()
    {
        return $this->username;
    }

    /**
     * @param string $username
     * @return void
     */
    public function setUsername($username)
    {
        $this->username = $username;
    }
}
