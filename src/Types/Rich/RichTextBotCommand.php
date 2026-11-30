<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class RichTextBotCommand
 * A bot command.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichTextBotCommand extends RichText
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'text', 'bot_command'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'text' => RichText::class,
        'bot_command' => true,
    ];

    /**
     * Type of the rich text, always “bot_command”
     *
     * @var string
     */
    protected $type = 'bot_command';

    /**
     * The text
     *
     * @var string|array|RichText
     */
    protected $text;

    /**
     * The bot command
     *
     * @var string
     */
    protected $botCommand;

    /**
     * @param string|array|RichText|null $text
     * @param string|null $botCommand
     */
    public function __construct($text = null, $botCommand = null)
    {
        if (null !== $text) {
            $this->text = $text;
        }

        if (null !== $botCommand) {
            $this->botCommand = $botCommand;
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
    public function getBotCommand()
    {
        return $this->botCommand;
    }

    /**
     * @param string $botCommand
     * @return void
     */
    public function setBotCommand($botCommand)
    {
        $this->botCommand = $botCommand;
    }
}
