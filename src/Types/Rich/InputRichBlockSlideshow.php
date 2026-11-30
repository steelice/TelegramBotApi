<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class InputRichBlockSlideshow
 * A slideshow, corresponding to the custom HTML tag <tg-slideshow>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichBlockSlideshow extends InputRichBlock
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
        'blocks' => ArrayOfInputRichBlock::class,
        'caption' => RichBlockCaption::class,
    ];

    /**
     * Type of the block, always “slideshow”
     *
     * @var string
     */
    protected $type = 'slideshow';

    /**
     * Elements of the slideshow
     *
     * @var InputRichBlock[]
     */
    protected $blocks;

    /**
     * Optional. Caption of the block
     *
     * @var RichBlockCaption|null
     */
    protected $caption;

    /**
     * @param InputRichBlock[]|null $blocks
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
     * @return InputRichBlock[]
     */
    public function getBlocks()
    {
        return $this->blocks;
    }

    /**
     * @param InputRichBlock[] $blocks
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
