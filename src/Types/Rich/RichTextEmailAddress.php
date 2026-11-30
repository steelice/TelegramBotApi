<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class RichTextEmailAddress
 * A text with an email address.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichTextEmailAddress extends RichText
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'text', 'email_address'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'text' => RichText::class,
        'email_address' => true,
    ];

    /**
     * Type of the rich text, always “email_address”
     *
     * @var string
     */
    protected $type = 'email_address';

    /**
     * The text
     *
     * @var string|array|RichText
     */
    protected $text;

    /**
     * The email address
     *
     * @var string
     */
    protected $emailAddress;

    /**
     * @param string|array|RichText|null $text
     * @param string|null $emailAddress
     */
    public function __construct($text = null, $emailAddress = null)
    {
        if (null !== $text) {
            $this->text = $text;
        }

        if (null !== $emailAddress) {
            $this->emailAddress = $emailAddress;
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
    public function getEmailAddress()
    {
        return $this->emailAddress;
    }

    /**
     * @param string $emailAddress
     * @return void
     */
    public function setEmailAddress($emailAddress)
    {
        $this->emailAddress = $emailAddress;
    }
}
