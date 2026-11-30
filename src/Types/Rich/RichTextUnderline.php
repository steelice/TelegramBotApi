<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class RichTextUnderline
 * An underlined text.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichTextUnderline extends RichText
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'text'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'text' => RichText::class,
    ];

    /**
     * Type of the rich text, always “underline”
     *
     * @var string
     */
    protected $type = 'underline';

    /**
     * The text
     *
     * @var string|array|RichText
     */
    protected $text;

    /**
     * @param string|array|RichText|null $text
     */
    public function __construct($text = null)
    {
        if (null !== $text) {
            $this->text = $text;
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
}
