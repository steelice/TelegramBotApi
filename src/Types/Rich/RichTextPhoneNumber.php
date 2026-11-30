<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class RichTextPhoneNumber
 * A text with a phone number.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichTextPhoneNumber extends RichText
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'text', 'phone_number'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'text' => RichText::class,
        'phone_number' => true,
    ];

    /**
     * Type of the rich text, always “phone_number”
     *
     * @var string
     */
    protected $type = 'phone_number';

    /**
     * The text
     *
     * @var string|array|RichText
     */
    protected $text;

    /**
     * The phone number
     *
     * @var string
     */
    protected $phoneNumber;

    /**
     * @param string|array|RichText|null $text
     * @param string|null $phoneNumber
     */
    public function __construct($text = null, $phoneNumber = null)
    {
        if (null !== $text) {
            $this->text = $text;
        }

        if (null !== $phoneNumber) {
            $this->phoneNumber = $phoneNumber;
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
    public function getPhoneNumber()
    {
        return $this->phoneNumber;
    }

    /**
     * @param string $phoneNumber
     * @return void
     */
    public function setPhoneNumber($phoneNumber)
    {
        $this->phoneNumber = $phoneNumber;
    }
}
