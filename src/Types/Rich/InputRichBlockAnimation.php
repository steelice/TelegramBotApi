<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\Types\InputMedia\InputMediaAnimation;

/**
 * Class InputRichBlockAnimation
 * A block with an animation, corresponding to the HTML tag <video>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichBlockAnimation extends InputRichBlock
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
        'animation' => InputMediaAnimation::class,
        'caption' => RichBlockCaption::class,
    ];

    /**
     * Type of the block, always “animation”
     *
     * @var string
     */
    protected $type = 'animation';

    /**
     * The animation. Caption is ignored.
     *
     * @var InputMediaAnimation
     */
    protected $animation;

    /**
     * Optional. Caption of the block
     *
     * @var RichBlockCaption|null
     */
    protected $caption;

    /**
     * @param InputMediaAnimation|null $animation
     * @param RichBlockCaption|null $caption
     */
    public function __construct($animation = null, $caption = null)
    {
        if (null !== $animation) {
            $this->animation = $animation;
        }

        $this->caption = $caption;
    }

    /**
     * @return InputMediaAnimation
     */
    public function getAnimation()
    {
        return $this->animation;
    }

    /**
     * @param InputMediaAnimation $animation
     * @return void
     */
    public function setAnimation($animation)
    {
        $this->animation = $animation;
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
