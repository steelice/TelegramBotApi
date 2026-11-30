<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class RichTextAnchorLink
 * A link to an anchor.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichTextAnchorLink extends RichText
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'text', 'anchor_name'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'text' => RichText::class,
        'anchor_name' => true,
    ];

    /**
     * Type of the rich text, always “anchor_link”
     *
     * @var string
     */
    protected $type = 'anchor_link';

    /**
     * The text
     *
     * @var string|array|RichText
     */
    protected $text;

    /**
     * The name of the anchor. If the name is empty, then the link brings back to the top of the message.
     *
     * @var string
     */
    protected $anchorName;

    /**
     * @param string|array|RichText|null $text
     * @param string|null $anchorName
     */
    public function __construct($text = null, $anchorName = null)
    {
        if (null !== $text) {
            $this->text = $text;
        }

        if (null !== $anchorName) {
            $this->anchorName = $anchorName;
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
    public function getAnchorName()
    {
        return $this->anchorName;
    }

    /**
     * @param string $anchorName
     * @return void
     */
    public function setAnchorName($anchorName)
    {
        $this->anchorName = $anchorName;
    }
}
