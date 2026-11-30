<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class InputRichBlockDetails
 * An expandable block for details disclosure, corresponding to the HTML tag <details>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichBlockDetails extends InputRichBlock
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'summary', 'blocks'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'summary' => RichText::class,
        'blocks' => ArrayOfInputRichBlock::class,
        'is_open' => true,
    ];

    /**
     * Type of the block, always “details”
     *
     * @var string
     */
    protected $type = 'details';

    /**
     * Always shown summary of the block
     *
     * @var string|array|RichText
     */
    protected $summary;

    /**
     * Content of the block
     *
     * @var InputRichBlock[]
     */
    protected $blocks;

    /**
     * Optional. True, if the content of the block is visible by default
     *
     * @var bool|null
     */
    protected $isOpen;

    /**
     * @param string|array|RichText|null $summary
     * @param InputRichBlock[]|null $blocks
     * @param bool|null $isOpen
     */
    public function __construct($summary = null, $blocks = null, $isOpen = null)
    {
        if (null !== $summary) {
            $this->summary = $summary;
        }

        if (null !== $blocks) {
            $this->blocks = $blocks;
        }

        $this->isOpen = $isOpen;
    }

    /**
     * @return string|array|RichText
     */
    public function getSummary()
    {
        return $this->summary;
    }

    /**
     * @param string|array|RichText $summary
     * @return void
     */
    public function setSummary($summary)
    {
        $this->summary = $summary;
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
     * @return bool|null
     */
    public function getIsOpen()
    {
        return $this->isOpen;
    }

    /**
     * @param bool|null $isOpen
     * @return void
     */
    public function setIsOpen($isOpen)
    {
        $this->isOpen = $isOpen;
    }
}
