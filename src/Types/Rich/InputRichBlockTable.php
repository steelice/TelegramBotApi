<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class InputRichBlockTable
 * A table, corresponding to the HTML tag <table>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichBlockTable extends InputRichBlock
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'cells'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'cells' => ArrayOfArrayOfRichBlockTableCell::class,
        'is_bordered' => true,
        'is_striped' => true,
        'is_compact' => true,
        'caption' => RichText::class,
    ];

    /**
     * Type of the block, always “table”
     *
     * @var string
     */
    protected $type = 'table';

    /**
     * Cells of the table
     *
     * @var RichBlockTableCell[][]
     */
    protected $cells;

    /**
     * Optional. True, if the table has borders
     *
     * @var bool|null
     */
    protected $isBordered;

    /**
     * Optional. True, if the table is striped
     *
     * @var bool|null
     */
    protected $isStriped;

    /**
     * Optional. True, if table cells have smaller indents
     *
     * @var bool|null
     */
    protected $isCompact;

    /**
     * Optional. Caption of the table
     *
     * @var string|array|RichText|null
     */
    protected $caption;

    /**
     * @param RichBlockTableCell[][]|null $cells
     * @param bool|null $isBordered
     * @param bool|null $isStriped
     * @param bool|null $isCompact
     * @param string|array|RichText|null $caption
     */
    public function __construct($cells = null, $isBordered = null, $isStriped = null, $isCompact = null, $caption = null)
    {
        if (null !== $cells) {
            $this->cells = $cells;
        }

        $this->isBordered = $isBordered;
        $this->isStriped = $isStriped;
        $this->isCompact = $isCompact;
        $this->caption = $caption;
    }

    /**
     * @return RichBlockTableCell[][]
     */
    public function getCells()
    {
        return $this->cells;
    }

    /**
     * @param RichBlockTableCell[][] $cells
     * @return void
     */
    public function setCells($cells)
    {
        $this->cells = $cells;
    }

    /**
     * @return bool|null
     */
    public function getIsBordered()
    {
        return $this->isBordered;
    }

    /**
     * @param bool|null $isBordered
     * @return void
     */
    public function setIsBordered($isBordered)
    {
        $this->isBordered = $isBordered;
    }

    /**
     * @return bool|null
     */
    public function getIsStriped()
    {
        return $this->isStriped;
    }

    /**
     * @param bool|null $isStriped
     * @return void
     */
    public function setIsStriped($isStriped)
    {
        $this->isStriped = $isStriped;
    }

    /**
     * @return bool|null
     */
    public function getIsCompact()
    {
        return $this->isCompact;
    }

    /**
     * @param bool|null $isCompact
     * @return void
     */
    public function setIsCompact($isCompact)
    {
        $this->isCompact = $isCompact;
    }

    /**
     * @return string|array|RichText|null
     */
    public function getCaption()
    {
        return $this->caption;
    }

    /**
     * @param string|array|RichText|null $caption
     * @return void
     */
    public function setCaption($caption)
    {
        $this->caption = $caption;
    }
}
