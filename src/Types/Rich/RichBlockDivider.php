<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class RichBlockDivider
 * A divider, corresponding to the HTML tag <hr/>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichBlockDivider extends RichBlock
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
    ];

    /**
     * Type of the block, always “divider”
     *
     * @var string
     */
    protected $type = 'divider';
}
