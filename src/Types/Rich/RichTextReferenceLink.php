<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class RichTextReferenceLink
 * A link to a reference.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichTextReferenceLink extends RichText
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'text', 'reference_name'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'text' => RichText::class,
        'reference_name' => true,
    ];

    /**
     * Type of the rich text, always “reference_link”
     *
     * @var string
     */
    protected $type = 'reference_link';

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
    protected $referenceName;

    /**
     * @param string|array|RichText|null $text
     * @param string|null $referenceName
     */
    public function __construct($text = null, $referenceName = null)
    {
        if (null !== $text) {
            $this->text = $text;
        }

        if (null !== $referenceName) {
            $this->referenceName = $referenceName;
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
    public function getReferenceName()
    {
        return $this->referenceName;
    }

    /**
     * @param string $referenceName
     * @return void
     */
    public function setReferenceName($referenceName)
    {
        $this->referenceName = $referenceName;
    }
}
