<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\Types\InputMedia\InputMediaVideo;

/**
 * Class InputRichBlockVideo
 * A block with a video, corresponding to the HTML tag <video>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichBlockVideo extends InputRichBlock
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'video'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'video' => InputMediaVideo::class,
        'caption' => RichBlockCaption::class,
    ];

    /**
     * Type of the block, always “video”
     *
     * @var string
     */
    protected $type = 'video';

    /**
     * The video. Caption is ignored.
     *
     * @var InputMediaVideo
     */
    protected $video;

    /**
     * Optional. Caption of the block
     *
     * @var RichBlockCaption|null
     */
    protected $caption;

    /**
     * @param InputMediaVideo|null $video
     * @param RichBlockCaption|null $caption
     */
    public function __construct($video = null, $caption = null)
    {
        if (null !== $video) {
            $this->video = $video;
        }

        $this->caption = $caption;
    }

    /**
     * @return InputMediaVideo
     */
    public function getVideo()
    {
        return $this->video;
    }

    /**
     * @param InputMediaVideo $video
     * @return void
     */
    public function setVideo($video)
    {
        $this->video = $video;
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
