<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\TypeInterface;

/**
 * Class RichMessage
 * Rich formatted message.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichMessage extends AbstractRichType implements TypeInterface
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['blocks'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'blocks' => ArrayOfRichBlock::class,
        'is_rtl' => true,
    ];

    /**
     * Content of the message
     *
     * @var RichBlock[]
     */
    protected $blocks;

    /**
     * Optional. True, if the rich message must be shown right-to-left
     *
     * @var bool|null
     */
    protected $isRtl;

    /**
     * @param RichBlock[]|null $blocks
     * @param bool|null $isRtl
     */
    public function __construct($blocks = null, $isRtl = null)
    {
        if (null !== $blocks) {
            $this->blocks = $blocks;
        }

        $this->isRtl = $isRtl;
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
     * @return bool|null
     */
    public function getIsRtl()
    {
        return $this->isRtl;
    }

    /**
     * @param bool|null $isRtl
     * @return void
     */
    public function setIsRtl($isRtl)
    {
        $this->isRtl = $isRtl;
    }
}
