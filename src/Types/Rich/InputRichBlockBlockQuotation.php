<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class InputRichBlockBlockQuotation
 * A block quotation, corresponding to the HTML tag <blockquote>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichBlockBlockQuotation extends InputRichBlock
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
        'credit' => RichText::class,
    ];

    /**
     * Type of the block, always “blockquote”
     *
     * @var string
     */
    protected $type = 'blockquote';

    /**
     * Content of the block
     *
     * @var InputRichBlock[]
     */
    protected $blocks;

    /**
     * Optional. Credit of the block
     *
     * @var string|array|RichText|null
     */
    protected $credit;

    /**
     * @param InputRichBlock[]|null $blocks
     * @param string|array|RichText|null $credit
     */
    public function __construct($blocks = null, $credit = null)
    {
        if (null !== $blocks) {
            $this->blocks = $blocks;
        }

        $this->credit = $credit;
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
     * @return string|array|RichText|null
     */
    public function getCredit()
    {
        return $this->credit;
    }

    /**
     * @param string|array|RichText|null $credit
     * @return void
     */
    public function setCredit($credit)
    {
        $this->credit = $credit;
    }
}
