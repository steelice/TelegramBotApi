<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class RichTextButton
 * A button.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichTextButton extends RichText
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'button'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'button' => RichMessageButton::class,
    ];

    /**
     * Type of the rich text, always “button”
     *
     * @var string
     */
    protected $type = 'button';

    /**
     * The button
     *
     * @var RichMessageButton
     */
    protected $button;

    /**
     * @param RichMessageButton|null $button
     */
    public function __construct($button = null)
    {
        if (null !== $button) {
            $this->button = $button;
        }
    }

    /**
     * @return RichMessageButton
     */
    public function getButton()
    {
        return $this->button;
    }

    /**
     * @param RichMessageButton $button
     * @return void
     */
    public function setButton($button)
    {
        $this->button = $button;
    }
}
