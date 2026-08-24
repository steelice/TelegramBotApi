<?php

namespace TelegramBot\Api\Types;

use TelegramBot\Api\BaseType;
use TelegramBot\Api\Collection\CollectionItemInterface;
use TelegramBot\Api\TypeInterface;

class BotCommand extends BaseType implements TypeInterface, CollectionItemInterface
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['command', 'description'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'command' => true,
        'description' => true,
        'is_ephemeral' => true,
    ];

    /**
     * Text of the command, 1-32 characters. Can contain only lowercase English letters, digits and underscores.
     *
     * @var string
     */
    protected $command;

    /**
     * Description of the command, 3-256 characters.
     *
     * @var string
     */
    protected $description;

    /**
     * Optional. True, if the command sends an ephemeral message, which can be seen only by the sender of the message and the bot
     *
     * @var bool|null
     */
    protected $isEphemeral;

    /**
     * @return string
     */
    public function getCommand()
    {
        return $this->command;
    }

    /**
     * @param string $command
     * @return void
     */
    public function setCommand($command)
    {
        $this->command = $command;
    }

    /**
     * @return string
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * @param string $description
     * @return void
     */
    public function setDescription($description)
    {
        $this->description = $description;
    }

    /**
     * @return bool|null
     */
    public function getIsEphemeral()
    {
        return $this->isEphemeral;
    }

    /**
     * @param bool|null $isEphemeral
     * @return void
     */
    public function setIsEphemeral($isEphemeral)
    {
        $this->isEphemeral = $isEphemeral;
    }
}
