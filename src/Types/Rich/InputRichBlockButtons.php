<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class InputRichBlockButtons
 * A block containing a list of buttons that are shown in one row, corresponding to the custom HTML tag <tg-button-row>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichBlockButtons extends InputRichBlock
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'buttons'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'buttons' => ArrayOfRichMessageButton::class,
        'align' => true,
    ];

    /**
     * Type of the block, always “buttons”
     *
     * @var string
     */
    protected $type = 'buttons';

    /**
     * List of 1-8 buttons to send
     *
     * @var RichMessageButton[]
     */
    protected $buttons;

    /**
     * Optional. Horizontal alignment of the buttons; one of “left”, “center” or “right”
     *
     * @var string|null
     */
    protected $align;

    /**
     * @param RichMessageButton[]|null $buttons
     * @param string|null $align
     */
    public function __construct($buttons = null, $align = null)
    {
        if (null !== $buttons) {
            $this->buttons = $buttons;
        }

        $this->align = $align;
    }

    /**
     * @return RichMessageButton[]
     */
    public function getButtons()
    {
        return $this->buttons;
    }

    /**
     * @param RichMessageButton[] $buttons
     * @return void
     */
    public function setButtons($buttons)
    {
        $this->buttons = $buttons;
    }

    /**
     * @return string|null
     */
    public function getAlign()
    {
        return $this->align;
    }

    /**
     * @param string|null $align
     * @return void
     */
    public function setAlign($align)
    {
        $this->align = $align;
    }
}
