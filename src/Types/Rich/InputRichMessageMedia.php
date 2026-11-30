<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\TypeInterface;
use TelegramBot\Api\Types\InputMedia\InputMedia;

/**
 * Class InputRichMessageMedia
 * Describes a media element embedded in an outgoing rich message.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichMessageMedia extends AbstractRichType implements TypeInterface
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['id', 'media'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'id' => true,
        'media' => InputMedia::class,
    ];

    /**
     * Unique identifier of the media used in a tg://photo?id=, tg://video?id=, tg://document?id= or tg://audio?id= link. 1-64 characters, only A-Z, a-z, 0-9, _ and - are allowed.
     *
     * @var string
     */
    protected $id;

    /**
     * The media to be sent. Everything except the media itself and its properties is ignored.
     *
     * @var InputMedia
     */
    protected $media;

    /**
     * @param string|null $id
     * @param InputMedia|null $media
     */
    public function __construct($id = null, $media = null)
    {
        if (null !== $id) {
            $this->id = $id;
        }

        if (null !== $media) {
            $this->media = $media;
        }
    }

    /**
     * @return string
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param string $id
     * @return void
     */
    public function setId($id)
    {
        $this->id = $id;
    }

    /**
     * @return InputMedia
     */
    public function getMedia()
    {
        return $this->media;
    }

    /**
     * @param InputMedia $media
     * @return void
     */
    public function setMedia($media)
    {
        $this->media = $media;
    }
}
