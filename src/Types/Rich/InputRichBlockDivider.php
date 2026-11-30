<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class InputRichBlockDivider
 * A divider, corresponding to the HTML tag <hr/>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichBlockDivider extends InputRichBlock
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
