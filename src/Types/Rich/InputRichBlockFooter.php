<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class InputRichBlockFooter
 * A footer, corresponding to the HTML tag <footer>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichBlockFooter extends InputRichBlock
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
    ];

    /**
     * Type of the block, always “footer”
     *
     * @var string
     */
    protected $type = 'footer';

    /**
     * Text of the block
     *
     * @var string|array|RichText
     */
    protected $text;

    /**
     * @param string|array|RichText|null $text
     */
    public function __construct($text = null)
    {
        if (null !== $text) {
            $this->text = $text;
        }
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
}
