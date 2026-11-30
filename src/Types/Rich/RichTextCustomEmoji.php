<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class RichTextCustomEmoji
 * A custom emoji.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichTextCustomEmoji extends RichText
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'custom_emoji_id', 'alternative_text'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'custom_emoji_id' => true,
        'alternative_text' => true,
    ];

    /**
     * Type of the rich text, always “custom_emoji”
     *
     * @var string
     */
    protected $type = 'custom_emoji';

    /**
     * Unique identifier of the custom emoji
     *
     * @var string
     */
    protected $customEmojiId;

    /**
     * Alternative emoji for the custom emoji
     *
     * @var string
     */
    protected $alternativeText;

    /**
     * @param string|null $customEmojiId
     * @param string|null $alternativeText
     */
    public function __construct($customEmojiId = null, $alternativeText = null)
    {
        if (null !== $customEmojiId) {
            $this->customEmojiId = $customEmojiId;
        }

        if (null !== $alternativeText) {
            $this->alternativeText = $alternativeText;
        }
    }

    /**
     * @return string
     */
    public function getCustomEmojiId()
    {
        return $this->customEmojiId;
    }

    /**
     * @param string $customEmojiId
     * @return void
     */
    public function setCustomEmojiId($customEmojiId)
    {
        $this->customEmojiId = $customEmojiId;
    }

    /**
     * @return string
     */
    public function getAlternativeText()
    {
        return $this->alternativeText;
    }

    /**
     * @param string $alternativeText
     * @return void
     */
    public function setAlternativeText($alternativeText)
    {
        $this->alternativeText = $alternativeText;
    }
}
