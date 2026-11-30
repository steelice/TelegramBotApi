<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\Types\InputMedia\InputMediaVoiceNote;

/**
 * Class InputRichBlockVoiceNote
 * A block with a voice note, corresponding to the HTML tag <audio>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichBlockVoiceNote extends InputRichBlock
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'voice_note'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'voice_note' => InputMediaVoiceNote::class,
        'caption' => RichBlockCaption::class,
    ];

    /**
     * Type of the block, always “voice_note”
     *
     * @var string
     */
    protected $type = 'voice_note';

    /**
     * The voice note. Caption is ignored.
     *
     * @var InputMediaVoiceNote
     */
    protected $voiceNote;

    /**
     * Optional. Caption of the block
     *
     * @var RichBlockCaption|null
     */
    protected $caption;

    /**
     * @param InputMediaVoiceNote|null $voiceNote
     * @param RichBlockCaption|null $caption
     */
    public function __construct($voiceNote = null, $caption = null)
    {
        if (null !== $voiceNote) {
            $this->voiceNote = $voiceNote;
        }

        $this->caption = $caption;
    }

    /**
     * @return InputMediaVoiceNote
     */
    public function getVoiceNote()
    {
        return $this->voiceNote;
    }

    /**
     * @param InputMediaVoiceNote $voiceNote
     * @return void
     */
    public function setVoiceNote($voiceNote)
    {
        $this->voiceNote = $voiceNote;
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
