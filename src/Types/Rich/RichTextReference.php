<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class RichTextReference
 * A reference.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichTextReference extends RichText
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'text', 'name'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'text' => RichText::class,
        'name' => true,
    ];

    /**
     * Type of the rich text, always “reference”
     *
     * @var string
     */
    protected $type = 'reference';

    /**
     * The text
     *
     * @var string|array|RichText
     */
    protected $text;

    /**
     * The name of the reference
     *
     * @var string
     */
    protected $name;

    /**
     * @param string|array|RichText|null $text
     * @param string|null $name
     */
    public function __construct($text = null, $name = null)
    {
        if (null !== $text) {
            $this->text = $text;
        }

        if (null !== $name) {
            $this->name = $name;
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
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * @param string $name
     * @return void
     */
    public function setName($name)
    {
        $this->name = $name;
    }
}
