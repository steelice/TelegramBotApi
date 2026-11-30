<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\Types\InputMedia\InputMediaDocument;

/**
 * Class InputRichBlockDocument
 * A block with a general file, corresponding to the custom HTML tag <tg-document>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichBlockDocument extends InputRichBlock
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'document'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'document' => InputMediaDocument::class,
        'caption' => RichBlockCaption::class,
    ];

    /**
     * Type of the block, always “document”
     *
     * @var string
     */
    protected $type = 'document';

    /**
     * The document. Caption is ignored.
     *
     * @var InputMediaDocument
     */
    protected $document;

    /**
     * Optional. Caption of the block
     *
     * @var RichBlockCaption|null
     */
    protected $caption;

    /**
     * @param InputMediaDocument|null $document
     * @param RichBlockCaption|null $caption
     */
    public function __construct($document = null, $caption = null)
    {
        if (null !== $document) {
            $this->document = $document;
        }

        $this->caption = $caption;
    }

    /**
     * @return InputMediaDocument
     */
    public function getDocument()
    {
        return $this->document;
    }

    /**
     * @param InputMediaDocument $document
     * @return void
     */
    public function setDocument($document)
    {
        $this->document = $document;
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
