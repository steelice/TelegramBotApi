<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\TypeInterface;

/**
 * Class RichBlockCaption
 * Caption of a rich formatted block.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichBlockCaption extends AbstractRichType implements TypeInterface
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['text'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'text' => RichText::class,
        'credit' => RichText::class,
    ];

    /**
     * Block caption
     *
     * @var string|array|RichText
     */
    protected $text;

    /**
     * Optional. Block credit which corresponds to the HTML tag <cite>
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
