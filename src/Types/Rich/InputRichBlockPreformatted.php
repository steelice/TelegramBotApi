<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class InputRichBlockPreformatted
 * A preformatted text block, corresponding to the nested HTML tags <pre> and <code>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichBlockPreformatted extends InputRichBlock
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
        'language' => true,
    ];

    /**
     * Type of the block, always “pre”
     *
     * @var string
     */
    protected $type = 'pre';

    /**
     * Text of the block
     *
     * @var string|array|RichText
     */
    protected $text;

    /**
     * Optional. The programming language of the text
     *
     * @var string|null
     */
    protected $language;

    /**
     * @param string|array|RichText|null $text
     * @param string|null $language
     */
    public function __construct($text = null, $language = null)
    {
        if (null !== $text) {
            $this->text = $text;
        }

        $this->language = $language;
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
     * @return string|null
     */
    public function getLanguage()
    {
        return $this->language;
    }

    /**
     * @param string|null $language
     * @return void
     */
    public function setLanguage($language)
    {
        $this->language = $language;
    }
}
