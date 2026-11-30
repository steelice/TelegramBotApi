<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class RichTextUrl
 * A text with a link.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichTextUrl extends RichText
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'text', 'url'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'text' => RichText::class,
        'url' => true,
    ];

    /**
     * Type of the rich text, always “url”
     *
     * @var string
     */
    protected $type = 'url';

    /**
     * The text
     *
     * @var string|array|RichText
     */
    protected $text;

    /**
     * URL of the link
     *
     * @var string
     */
    protected $url;

    /**
     * @param string|array|RichText|null $text
     * @param string|null $url
     */
    public function __construct($text = null, $url = null)
    {
        if (null !== $text) {
            $this->text = $text;
        }

        if (null !== $url) {
            $this->url = $url;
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
    public function getUrl()
    {
        return $this->url;
    }

    /**
     * @param string $url
     * @return void
     */
    public function setUrl($url)
    {
        $this->url = $url;
    }
}
