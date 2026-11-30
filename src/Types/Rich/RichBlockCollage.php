<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class RichBlockCollage
 * A collage, corresponding to the custom HTML tag <tg-collage>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichBlockCollage extends RichBlock
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'blocks'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'blocks' => ArrayOfRichBlock::class,
        'caption' => RichBlockCaption::class,
    ];

    /**
     * Type of the block, always “collage”
     *
     * @var string
     */
    protected $type = 'collage';

    /**
     * Elements of the collage
     *
     * @var RichBlock[]
     */
    protected $blocks;

    /**
     * Optional. Caption of the block
     *
     * @var RichBlockCaption|null
     */
    protected $caption;

    /**
     * @param RichBlock[]|null $blocks
     * @param RichBlockCaption|null $caption
     */
    public function __construct($blocks = null, $caption = null)
    {
        if (null !== $blocks) {
            $this->blocks = $blocks;
        }

        $this->caption = $caption;
    }

    /**
     * @return RichBlock[]
     */
    public function getBlocks()
    {
        return $this->blocks;
    }

    /**
     * @param RichBlock[] $blocks
     * @return void
     */
    public function setBlocks($blocks)
    {
        $this->blocks = $blocks;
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
