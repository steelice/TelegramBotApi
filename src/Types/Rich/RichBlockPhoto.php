<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\Types\ArrayOfPhotoSize;
use TelegramBot\Api\Types\PhotoSize;

/**
 * Class RichBlockPhoto
 * A block with a photo, corresponding to the HTML tag <img>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichBlockPhoto extends RichBlock
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'photo'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'photo' => ArrayOfPhotoSize::class,
        'has_spoiler' => true,
        'caption' => RichBlockCaption::class,
    ];

    /**
     * Type of the block, always “photo”
     *
     * @var string
     */
    protected $type = 'photo';

    /**
     * Available sizes of the photo
     *
     * @var PhotoSize[]
     */
    protected $photo;

    /**
     * Optional. True, if the media preview is covered by a spoiler animation
     *
     * @var bool|null
     */
    protected $hasSpoiler;

    /**
     * Optional. Caption of the block
     *
     * @var RichBlockCaption|null
     */
    protected $caption;

    /**
     * @param PhotoSize[]|null $photo
     * @param bool|null $hasSpoiler
     * @param RichBlockCaption|null $caption
     */
    public function __construct($photo = null, $hasSpoiler = null, $caption = null)
    {
        if (null !== $photo) {
            $this->photo = $photo;
        }

        $this->hasSpoiler = $hasSpoiler;
        $this->caption = $caption;
    }

    /**
     * @return PhotoSize[]
     */
    public function getPhoto()
    {
        return $this->photo;
    }

    /**
     * @param PhotoSize[] $photo
     * @return void
     */
    public function setPhoto($photo)
    {
        $this->photo = $photo;
    }

    /**
     * @return bool|null
     */
    public function getHasSpoiler()
    {
        return $this->hasSpoiler;
    }

    /**
     * @param bool|null $hasSpoiler
     * @return void
     */
    public function setHasSpoiler($hasSpoiler)
    {
        $this->hasSpoiler = $hasSpoiler;
    }

    /**
     * @return RichBlockCaption|null
     */
    public function getCaption()
    {
        return $this->caption;
    }

    /**
     * @param RichBlockCaption|null $caption
     * @return void
     */
    public function setCaption($caption)
    {
        $this->caption = $caption;
    }
}
