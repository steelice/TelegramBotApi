<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class InputRichBlockList
 * A list of blocks, corresponding to the HTML tag <ul> or <ol> with multiple nested tags <li>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichBlockList extends InputRichBlock
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'items'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'items' => ArrayOfInputRichBlockListItem::class,
    ];

    /**
     * Type of the block, always “list”
     *
     * @var string
     */
    protected $type = 'list';

    /**
     * Items of the list
     *
     * @var InputRichBlockListItem[]
     */
    protected $items;

    /**
     * @param InputRichBlockListItem[]|null $items
     */
    public function __construct($items = null)
    {
        if (null !== $items) {
            $this->items = $items;
        }
    }

    /**
     * @return InputRichBlockListItem[]
     */
    public function getItems()
    {
        return $this->items;
    }

    /**
     * @param InputRichBlockListItem[] $items
     * @return void
     */
    public function setItems($items)
    {
        $this->items = $items;
    }
}
