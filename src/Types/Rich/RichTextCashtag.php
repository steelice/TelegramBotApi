<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class RichTextCashtag
 * A cashtag.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichTextCashtag extends RichText
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'text', 'cashtag'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'text' => RichText::class,
        'cashtag' => true,
    ];

    /**
     * Type of the rich text, always “cashtag”
     *
     * @var string
     */
    protected $type = 'cashtag';

    /**
     * The text
     *
     * @var string|array|RichText
     */
    protected $text;

    /**
     * The cashtag
     *
     * @var string
     */
    protected $cashtag;

    /**
     * @param string|array|RichText|null $text
     * @param string|null $cashtag
     */
    public function __construct($text = null, $cashtag = null)
    {
        if (null !== $text) {
            $this->text = $text;
        }

        if (null !== $cashtag) {
            $this->cashtag = $cashtag;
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
    public function getCashtag()
    {
        return $this->cashtag;
    }

    /**
     * @param string $cashtag
     * @return void
     */
    public function setCashtag($cashtag)
    {
        $this->cashtag = $cashtag;
    }
}
