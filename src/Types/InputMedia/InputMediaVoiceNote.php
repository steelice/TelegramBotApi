<?php

namespace TelegramBot\Api\Types\InputMedia;

use TelegramBot\Api\InvalidArgumentException;

/**
 * Class InputMediaVoiceNote
 * Represents a voice message file to be sent.
 *
 * @package TelegramBot\Api\Types\InputMedia
 */
class InputMediaVoiceNote extends InputMedia
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'media'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'media' => true,
        'caption' => true,
        'parse_mode' => true,
        'caption_entities' => true,
        'duration' => true,
    ];

    /**
     * Type of the media, must be voice_note
     *
     * @var string
     */
    protected $type = 'voice_note';

    /**
     * File to send. Pass a file_id to send a file that exists on the Telegram servers, pass an HTTP URL
     * for Telegram to get a file from the Internet, or pass "attach://<file_attach_name>" to upload a new one.
     *
     * @var string
     */
    protected $media;

    /**
     * Optional. Caption of the voice message to be sent, 0-1024 characters after entities parsing
     *
     * @var string|null
     */
    protected $caption;

    /**
     * Optional. Mode for parsing entities in the voice message caption
     *
     * @var string|null
     */
    protected $parseMode;

    /**
     * Optional. List of special entities that appear in the caption, which can be specified instead of parse_mode
     *
     * @var array|null
     */
    protected $captionEntities;

    /**
     * Optional. Duration of the voice message in seconds
     *
     * @var int|null
     */
    protected $duration;

    /**
     * @param string|null $media
     * @param string|null $caption
     * @param string|null $parseMode
     * @param array|null $captionEntities
     * @param int|null $duration
     */
    public function __construct($media = null, $caption = null, $parseMode = null, $captionEntities = null, $duration = null)
    {
        if (null !== $media) {
            $this->media = $media;
        }

        $this->caption = $caption;
        $this->parseMode = $parseMode;
        $this->captionEntities = $captionEntities;
        $this->duration = $duration;
    }

    /**
     * @param array $data
     * @return static
     * @throws InvalidArgumentException
     */
    public static function fromResponse($data)
    {
        self::validate($data);
        /** @psalm-suppress UnsafeInstantiation */
        $instance = new static();
        $instance->map($data);

        return $instance;
    }

    /**
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @param string $type
     * @return void
     */
    public function setType($type)
    {
        $this->type = $type;
    }

    /**
     * @return string
     */
    public function getMedia()
    {
        return $this->media;
    }

    /**
     * @param string $media
     * @return void
     */
    public function setMedia($media)
    {
        $this->media = $media;
    }

    /**
     * @return string|null
     */
    public function getCaption()
    {
        return $this->caption;
    }

    /**
     * @param string|null $caption
     * @return void
     */
    public function setCaption($caption)
    {
        $this->caption = $caption;
    }

    /**
     * @return string|null
     */
    public function getParseMode()
    {
        return $this->parseMode;
    }

    /**
     * @param string|null $parseMode
     * @return void
     */
    public function setParseMode($parseMode)
    {
        $this->parseMode = $parseMode;
    }

    /**
     * @return array|null
     */
    public function getCaptionEntities()
    {
        return $this->captionEntities;
    }

    /**
     * @param array|null $captionEntities
     * @return void
     */
    public function setCaptionEntities($captionEntities)
    {
        $this->captionEntities = $captionEntities;
    }

    /**
     * @return int|null
     */
    public function getDuration()
    {
        return $this->duration;
    }

    /**
     * @param int|null $duration
     * @return void
     */
    public function setDuration($duration)
    {
        $this->duration = $duration;
    }
}
