<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class RichTextAnchor
 * An anchor.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichTextAnchor extends RichText
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'name'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'name' => true,
    ];

    /**
     * Type of the rich text, always “anchor”
     *
     * @var string
     */
    protected $type = 'anchor';

    /**
     * The name of the anchor
     *
     * @var string
     */
    protected $name;

    /**
     * @param string|null $name
     */
    public function __construct($name = null)
    {
        if (null !== $name) {
            $this->name = $name;
        }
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
