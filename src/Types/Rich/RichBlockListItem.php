<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\TypeInterface;

/**
 * Class RichBlockListItem
 * An item of a list.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichBlockListItem extends AbstractRichType implements TypeInterface
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['label', 'blocks'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'label' => true,
        'blocks' => ArrayOfRichBlock::class,
        'has_checkbox' => true,
        'is_checked' => true,
        'value' => true,
        'type' => true,
    ];

    /**
     * Label of the item
     *
     * @var string
     */
    protected $label;

    /**
     * The content of the item
     *
     * @var RichBlock[]
     */
    protected $blocks;

    /**
     * Optional. True, if the item has a checkbox
     *
     * @var bool|null
     */
    protected $hasCheckbox;

    /**
     * Optional. True, if the item has a checked checkbox
     *
     * @var bool|null
     */
    protected $isChecked;

    /**
     * Optional. For ordered lists, the numeric value of the item label
     *
     * @var int|null
     */
    protected $value;

    /**
     * Optional. For ordered lists, the type of the item label; one of “a”, “A”, “i”, “I” or “1”
     *
     * @var string|null
     */
    protected $type;

    /**
     * @param string|null $label
     * @param RichBlock[]|null $blocks
     * @param bool|null $hasCheckbox
     * @param bool|null $isChecked
     * @param int|null $value
     * @param string|null $type
     */
    public function __construct($label = null, $blocks = null, $hasCheckbox = null, $isChecked = null, $value = null, $type = null)
    {
        if (null !== $label) {
            $this->label = $label;
        }

        if (null !== $blocks) {
            $this->blocks = $blocks;
        }

        $this->hasCheckbox = $hasCheckbox;
        $this->isChecked = $isChecked;
        $this->value = $value;
        $this->type = $type;
    }

    /**
     * @return string
     */
    public function getLabel()
    {
        return $this->label;
    }

    /**
     * @param string $label
     * @return void
     */
    public function setLabel($label)
    {
        $this->label = $label;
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
    public function getHasCheckbox()
    {
        return $this->hasCheckbox;
    }

    /**
     * @param bool|null $hasCheckbox
     * @return void
     */
    public function setHasCheckbox($hasCheckbox)
    {
        $this->hasCheckbox = $hasCheckbox;
    }

    /**
     * @return bool|null
     */
    public function getIsChecked()
    {
        return $this->isChecked;
    }

    /**
     * @param bool|null $isChecked
     * @return void
     */
    public function setIsChecked($isChecked)
    {
        $this->isChecked = $isChecked;
    }

    /**
     * @return int|null
     */
    public function getValue()
    {
        return $this->value;
    }

    /**
     * @param int|null $value
     * @return void
     */
    public function setValue($value)
    {
        $this->value = $value;
    }

    /**
     * @return string|null
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @param string|null $type
     * @return void
     */
    public function setType($type)
    {
        $this->type = $type;
    }
}
