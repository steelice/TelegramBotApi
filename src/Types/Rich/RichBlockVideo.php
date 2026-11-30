<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\Types\Video;

/**
 * Class RichBlockVideo
 * A block with a video, corresponding to the HTML tag <video>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichBlockVideo extends RichBlock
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
        'video' => Video::class,
        'has_spoiler' => true,
        'caption' => RichBlockCaption::class,
    ];

    /**
     * Type of the block, always “video”
     *
     * @var string
     */
    protected $type = 'video';

    /**
     * The video
     *
     * @var Video
     */
    protected $video;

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
     * @param Video|null $video
     * @param bool|null $hasSpoiler
     * @param RichBlockCaption|null $caption
     */
    public function __construct($video = null, $hasSpoiler = null, $caption = null)
    {
        if (null !== $video) {
            $this->video = $video;
        }

        $this->hasSpoiler = $hasSpoiler;
        $this->caption = $caption;
    }

    /**
     * @return Video
     */
    public function getVideo()
    {
        return $this->video;
    }

    /**
     * @param Video $video
     * @return void
     */
    public function setVideo($video)
    {
        $this->video = $video;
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
