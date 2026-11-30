<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class RichBlockList
 * A list of blocks, corresponding to the HTML tag <ul> or <ol> with multiple nested tags <li>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichBlockList extends RichBlock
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
        'items' => ArrayOfRichBlockListItem::class,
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
     * @var RichBlockListItem[]
     */
    protected $items;

    /**
     * @param RichBlockListItem[]|null $items
     */
    public function __construct($items = null)
    {
        if (null !== $items) {
            $this->items = $items;
        }
    }

    /**
     * @return RichBlockListItem[]
     */
    public function getItems()
    {
        return $this->items;
    }

    /**
     * @param RichBlockListItem[] $items
     * @return void
     */
    public function setItems($items)
    {
        $this->items = $items;
    }
}
