<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\Types\Animation;

/**
 * Class RichBlockAnimation
 * A block with an animation, corresponding to the HTML tag <video>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichBlockAnimation extends RichBlock
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'animation'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'animation' => Animation::class,
        'has_spoiler' => true,
        'caption' => RichBlockCaption::class,
    ];

    /**
     * Type of the block, always “animation”
     *
     * @var string
     */
    protected $type = 'animation';

    /**
     * The animation
     *
     * @var Animation
     */
    protected $animation;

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
     * @param Animation|null $animation
     * @param bool|null $hasSpoiler
     * @param RichBlockCaption|null $caption
     */
    public function __construct($animation = null, $hasSpoiler = null, $caption = null)
    {
        if (null !== $animation) {
            $this->animation = $animation;
        }

        $this->hasSpoiler = $hasSpoiler;
        $this->caption = $caption;
    }

    /**
     * @return Animation
     */
    public function getAnimation()
    {
        return $this->animation;
    }

    /**
     * @param Animation $animation
     * @return void
     */
    public function setAnimation($animation)
    {
        $this->animation = $animation;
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
