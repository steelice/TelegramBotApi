<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class RichTextHashtag
 * A hashtag.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichTextHashtag extends RichText
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'text', 'hashtag'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'text' => RichText::class,
        'hashtag' => true,
    ];

    /**
     * Type of the rich text, always “hashtag”
     *
     * @var string
     */
    protected $type = 'hashtag';

    /**
     * The text
     *
     * @var string|array|RichText
     */
    protected $text;

    /**
     * The hashtag
     *
     * @var string
     */
    protected $hashtag;

    /**
     * @param string|array|RichText|null $text
     * @param string|null $hashtag
     */
    public function __construct($text = null, $hashtag = null)
    {
        if (null !== $text) {
            $this->text = $text;
        }

        if (null !== $hashtag) {
            $this->hashtag = $hashtag;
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
    public function getHashtag()
    {
        return $this->hashtag;
    }

    /**
     * @param string $hashtag
     * @return void
     */
    public function setHashtag($hashtag)
    {
        $this->hashtag = $hashtag;
    }
}
