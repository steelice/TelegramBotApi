<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class InputRichBlockSectionHeading
 * A section heading, corresponding to the HTML tags <h1> - <h6>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichBlockSectionHeading extends InputRichBlock
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'text', 'size'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'text' => RichText::class,
        'size' => true,
    ];

    /**
     * Type of the block, always “heading”
     *
     * @var string
     */
    protected $type = 'heading';

    /**
     * Text of the block
     *
     * @var string|array|RichText
     */
    protected $text;

    /**
     * Relative size of the text font; 1-6, 1 is the largest, 6 is the smallest
     *
     * @var int
     */
    protected $size;

    /**
     * @param string|array|RichText|null $text
     * @param int|null $size
     */
    public function __construct($text = null, $size = null)
    {
        if (null !== $text) {
            $this->text = $text;
        }

        if (null !== $size) {
            $this->size = $size;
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

    /**
     * @return int
     */
    public function getSize()
    {
        return $this->size;
    }

    /**
     * @param int $size
     * @return void
     */
    public function setSize($size)
    {
        $this->size = $size;
    }
}
