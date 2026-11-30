<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class InputRichBlockExpandableBlockQuotation
 * A block quotation, corresponding to the HTML tag <blockquote> with the custom attribute "collapsed".
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichBlockExpandableBlockQuotation extends InputRichBlock
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'text'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'text' => RichText::class,
        'credit' => RichText::class,
    ];

    /**
     * Type of the block, always “expandable_blockquote”
     *
     * @var string
     */
    protected $type = 'expandable_blockquote';

    /**
     * Content of the block
     *
     * @var string|array|RichText
     */
    protected $text;

    /**
     * Optional. Credit of the block
     *
     * @var string|array|RichText|null
     */
    protected $credit;

    /**
     * @param string|array|RichText|null $text
     * @param string|array|RichText|null $credit
     */
    public function __construct($text = null, $credit = null)
    {
        if (null !== $text) {
            $this->text = $text;
        }

        $this->credit = $credit;
    }

    /**
     * @return string|array|RichText
     */
    public function getText()
    {
        return $this->text;
    }

    /**
     * @param string|array|RichText $text
     * @return void
     */
    public function setText($text)
    {
        $this->text = $text;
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
