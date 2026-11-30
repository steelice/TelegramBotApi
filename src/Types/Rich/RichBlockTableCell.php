<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\TypeInterface;

/**
 * Class RichBlockTableCell
 * Cell in a table.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichBlockTableCell extends AbstractRichType implements TypeInterface
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = [];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'text' => RichText::class,
        'is_header' => true,
        'colspan' => true,
        'rowspan' => true,
        'align' => true,
        'valign' => true,
    ];

    /**
     * Optional. Text in the cell. If omitted, then the cell is invisible.
     *
     * @var string|array|RichText|null
     */
    protected $text;

    /**
     * Optional. True, if the cell is a header cell
     *
     * @var bool|null
     */
    protected $isHeader;

    /**
     * Optional. The number of columns the cell spans if it is bigger than 1
     *
     * @var int|null
     */
    protected $colspan;

    /**
     * Optional. The number of rows the cell spans if it is bigger than 1
     *
     * @var int|null
     */
    protected $rowspan;

    /**
     * Horizontal cell content alignment; one of “left”, “center” or “right”
     *
     * @var string|null
     */
    protected $align;

    /**
     * Vertical cell content alignment; one of “top”, “middle” or “bottom”
     *
     * @var string|null
     */
    protected $valign;

    /**
     * @param string|array|RichText|null $text
     * @param bool|null $isHeader
     * @param int|null $colspan
     * @param int|null $rowspan
     * @param string|null $align
     * @param string|null $valign
     */
    public function __construct($text = null, $isHeader = null, $colspan = null, $rowspan = null, $align = null, $valign = null)
    {
        $this->text = $text;
        $this->isHeader = $isHeader;
        $this->colspan = $colspan;
        $this->rowspan = $rowspan;
        $this->align = $align;
        $this->valign = $valign;
    }

    /**
     * @return string|array|RichText|null
     */
    public function getText()
    {
        return $this->text;
    }

    /**
     * @param string|array|RichText|null $text
     * @return void
     */
    public function setText($text)
    {
        $this->text = $text;
    }

    /**
     * @return bool|null
     */
    public function getIsHeader()
    {
        return $this->isHeader;
    }

    /**
     * @param bool|null $isHeader
     * @return void
     */
    public function setIsHeader($isHeader)
    {
        $this->isHeader = $isHeader;
    }

    /**
     * @return int|null
     */
    public function getColspan()
    {
        return $this->colspan;
    }

    /**
     * @param int|null $colspan
     * @return void
     */
    public function setColspan($colspan)
    {
        $this->colspan = $colspan;
    }

    /**
     * @return int|null
     */
    public function getRowspan()
    {
        return $this->rowspan;
    }

    /**
     * @param int|null $rowspan
     * @return void
     */
    public function setRowspan($rowspan)
    {
        $this->rowspan = $rowspan;
    }

    /**
     * @return string|null
     */
    public function getAlign()
    {
        return $this->align;
    }

    /**
     * @param string|null $align
     * @return void
     */
    public function setAlign($align)
    {
        $this->align = $align;
    }

    /**
     * @return string|null
     */
    public function getValign()
    {
        return $this->valign;
    }

    /**
     * @param string|null $valign
     * @return void
     */
    public function setValign($valign)
    {
        $this->valign = $valign;
    }
}
