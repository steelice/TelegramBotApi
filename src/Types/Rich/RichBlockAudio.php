<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\Types\Audio;

/**
 * Class RichBlockAudio
 * A block with a music file, corresponding to the HTML tag <audio>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichBlockAudio extends RichBlock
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
        'audio' => Audio::class,
        'caption' => RichBlockCaption::class,
    ];

    /**
     * Type of the block, always “audio”
     *
     * @var string
     */
    protected $type = 'audio';

    /**
     * The audio
     *
     * @var Audio
     */
    protected $audio;

    /**
     * Optional. Caption of the block
     *
     * @var RichBlockCaption|null
     */
    protected $caption;

    /**
     * @param Audio|null $audio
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
     * @return Audio
     */
    public function getAudio()
    {
        return $this->audio;
    }

    /**
     * @param Audio $audio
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
