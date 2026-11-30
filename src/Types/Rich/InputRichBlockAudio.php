<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\Types\InputMedia\InputMediaAudio;

/**
 * Class InputRichBlockAudio
 * A block with a music file, corresponding to the HTML tag <audio>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichBlockAudio extends InputRichBlock
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'audio'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'audio' => InputMediaAudio::class,
        'caption' => RichBlockCaption::class,
    ];

    /**
     * Type of the block, always “audio”
     *
     * @var string
     */
    protected $type = 'audio';

    /**
     * The audio. Caption is ignored.
     *
     * @var InputMediaAudio
     */
    protected $audio;

    /**
     * Optional. Caption of the block
     *
     * @var RichBlockCaption|null
     */
    protected $caption;

    /**
     * @param InputMediaAudio|null $audio
     * @param RichBlockCaption|null $caption
     */
    public function __construct($audio = null, $caption = null)
    {
        if (null !== $audio) {
            $this->audio = $audio;
        }

        $this->caption = $caption;
    }

    /**
     * @return InputMediaAudio
     */
    public function getAudio()
    {
        return $this->audio;
    }

    /**
     * @param InputMediaAudio $audio
     * @return void
     */
    public function setAudio($audio)
    {
        $this->audio = $audio;
    }

    /**
     * @return RichBlockCaption|null
     */
    public function getCaption()
    {
        return $this->caption;
    }

    /**
     * @param RichBlockCaption|null $caption
     * @return void
     */
    public function setCaption($caption)
    {
        $this->caption = $caption;
    }
}
