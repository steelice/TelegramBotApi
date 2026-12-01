<?php

namespace TelegramBot\Api\Types;

use TelegramBot\Api\BaseType;
use TelegramBot\Api\TypeInterface;

/**
 * Class InputSticker
 * This object describes a sticker to be added to a sticker set.
 *
 * To upload a new file, reference it from $sticker with "attach://<name>" and pass the
 * ["<name>" => new \CURLFile(...)] pair in the $attachments argument of the BotApi method.
 *
 * @package TelegramBot\Api\Types
 */
class InputSticker extends BaseType implements TypeInterface
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['sticker', 'format', 'emoji_list'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'sticker' => true,
        'format' => true,
        'emoji_list' => true,
        'mask_position' => MaskPosition::class,
        'keywords' => true,
    ];

    /**
     * The added sticker. Pass a file_id as a String to send a file that already exists on the Telegram servers,
     * pass an HTTP URL as a String for Telegram to get a file from the Internet, or pass
     * "attach://<file_attach_name>" to upload a new file using multipart/form-data under <file_attach_name>.
     * Animated and video stickers can't be uploaded via HTTP URL.
     *
     * @var string
     */
    protected $sticker;

    /**
     * Format of the added sticker, must be one of "static" for a .WEBP or .PNG image, "animated" for a .TGS
     * animation, "video" for a .WEBM video
     *
     * @var string
     */
    protected $format;

    /**
     * List of 1-20 emoji associated with the sticker
     *
     * @var string[]
     */
    protected $emojiList;

    /**
     * Optional. Position where the mask should be placed on faces. For "mask" stickers only.
     *
     * @var MaskPosition|null
     */
    protected $maskPosition;

    /**
     * Optional. List of 0-20 search keywords for the sticker with total length of up to 64 characters.
     * For "regular" and "custom_emoji" stickers only.
     *
     * @var string[]|null
     */
    protected $keywords;

    /**
     * @param string|null $sticker file_id, HTTP URL or "attach://<file_attach_name>"
     * @param string|null $format "static", "animated" or "video"
     * @param string[]|null $emojiList 1-20 emoji associated with the sticker
     * @param MaskPosition|null $maskPosition For "mask" stickers only
     * @param string[]|null $keywords For "regular" and "custom_emoji" stickers only
     */
    public function __construct(
        $sticker = null,
        $format = null,
        $emojiList = null,
        $maskPosition = null,
        $keywords = null
    ) {
        if (null !== $sticker) {
            $this->sticker = $sticker;
        }
        if (null !== $format) {
            $this->format = $format;
        }
        if (null !== $emojiList) {
            $this->setEmojiList($emojiList);
        }
        $this->maskPosition = $maskPosition;
        $this->setKeywords($keywords);
    }

    /**
     * @return string
     */
    public function getSticker()
    {
        return $this->sticker;
    }

    /**
     * @param string $sticker
     * @return void
     */
    public function setSticker($sticker)
    {
        $this->sticker = $sticker;
    }

    /**
     * @return string
     */
    public function getFormat()
    {
        return $this->format;
    }

    /**
     * @param string $format
     * @return void
     */
    public function setFormat($format)
    {
        $this->format = $format;
    }

    /**
     * @return string[]
     */
    public function getEmojiList()
    {
        return $this->emojiList;
    }

    /**
     * @param string[] $emojiList
     * @return void
     */
    public function setEmojiList(array $emojiList)
    {
        // Re-index so that the list is always serialized as a JSON array, never as an object.
        $this->emojiList = array_values($emojiList);
    }

    /**
     * @return MaskPosition|null
     */
    public function getMaskPosition()
    {
        return $this->maskPosition;
    }

    /**
     * @param MaskPosition|null $maskPosition
     * @return void
     */
    public function setMaskPosition($maskPosition)
    {
        $this->maskPosition = $maskPosition;
    }

    /**
     * @return string[]|null
     */
    public function getKeywords()
    {
        return $this->keywords;
    }

    /**
     * @param string[]|null $keywords
     * @return void
     */
    public function setKeywords($keywords)
    {
        $this->keywords = null === $keywords ? null : array_values($keywords);
    }
}
