<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\Types\InputMedia\InputMediaPhoto;

/**
 * Class InputRichBlockPhoto
 * A block with a photo, corresponding to the HTML tag <img>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichBlockPhoto extends InputRichBlock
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
        'photo' => InputMediaPhoto::class,
        'caption' => RichBlockCaption::class,
    ];

    /**
     * Type of the block, always “photo”
     *
     * @var string
     */
    protected $type = 'photo';

    /**
     * The photo. Caption is ignored.
     *
     * @var InputMediaPhoto
     */
    protected $photo;

    /**
     * Optional. Caption of the block
     *
     * @var RichBlockCaption|null
     */
    protected $caption;

    /**
     * @param InputMediaPhoto|null $photo
     * @param RichBlockCaption|null $caption
     */
    public function __construct($photo = null, $caption = null)
    {
        if (null !== $photo) {
            $this->photo = $photo;
        }

        $this->caption = $caption;
    }

    /**
     * @return InputMediaPhoto
     */
    public function getPhoto()
    {
        return $this->photo;
    }

    /**
     * @param InputMediaPhoto $photo
     * @return void
     */
    public function setPhoto($photo)
    {
        $this->photo = $photo;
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
