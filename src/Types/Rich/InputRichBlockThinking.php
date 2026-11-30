<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class InputRichBlockThinking
 * A block with a “Thinking…” placeholder, corresponding to the custom HTML tag <tg-thinking>. The block may be used only in sendRichMessageDraft.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichBlockThinking extends InputRichBlock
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
     * Type of the block, always “thinking”
     *
     * @var string
     */
    protected $type = 'thinking';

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
