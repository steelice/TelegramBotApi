<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\InvalidArgumentException;
use TelegramBot\Api\TypeInterface;

/**
 * Class InputRichMessage
 * Describes a rich message to be sent. Exactly one of the fields html, markdown or blocks must be used.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichMessage extends AbstractRichType implements TypeInterface
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = [];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'blocks' => ArrayOfInputRichBlock::class,
        'html' => true,
        'markdown' => true,
        'media' => ArrayOfInputRichMessageMedia::class,
        'is_rtl' => true,
        'skip_entity_detection' => true,
    ];

    /**
     * Optional. Content of the rich message to send described as a list of blocks
     *
     * @var InputRichBlock[]|null
     */
    protected $blocks;

    /**
     * Optional. Content of the rich message to send described using HTML formatting
     *
     * @var string|null
     */
    protected $html;

    /**
     * Optional. Content of the rich message to send described using Markdown formatting
     *
     * @var string|null
     */
    protected $markdown;

    /**
     * Optional. List of media that are specified in the markdown or html fields using tg://photo?id=,
     * tg://video?id=, tg://document?id= and tg://audio?id= links
     *
     * @var InputRichMessageMedia[]|null
     */
    protected $media;

    /**
     * Optional. Pass True if the rich message must be shown right-to-left
     *
     * @var bool|null
     */
    protected $isRtl;

    /**
     * Optional. Pass True to skip automatic detection of entities (e.g., URLs, email addresses, username
     * mentions, hashtags, cashtags, bot commands, or phone numbers) in the text
     *
     * @var bool|null
     */
    protected $skipEntityDetection;

    /**
     * @param InputRichBlock[]|null $blocks
     * @param string|null $html
     * @param string|null $markdown
     * @param InputRichMessageMedia[]|null $media
     * @param bool|null $isRtl
     * @param bool|null $skipEntityDetection
     */
    public function __construct(
        $blocks = null,
        $html = null,
        $markdown = null,
        $media = null,
        $isRtl = null,
        $skipEntityDetection = null
    ) {
        $this->blocks = $blocks;
        $this->html = $html;
        $this->markdown = $markdown;
        $this->media = $media;
        $this->isRtl = $isRtl;
        $this->skipEntityDetection = $skipEntityDetection;
    }

    /**
     * Build a rich message from a list of blocks.
     *
     * @param InputRichBlock[] $blocks
     * @param bool|null $isRtl
     * @return self
     */
    public static function fromBlocks(array $blocks, $isRtl = null)
    {
        return new self($blocks, null, null, null, $isRtl);
    }

    /**
     * Build a rich message from HTML formatted content.
     *
     * @param string $html
     * @param InputRichMessageMedia[]|null $media Media referenced by the tg://photo?id= style links of the content
     * @param bool|null $isRtl
     * @return self
     */
    public static function fromHtml($html, ?array $media = null, $isRtl = null)
    {
        return new self(null, $html, null, $media, $isRtl);
    }

    /**
     * Build a rich message from Markdown formatted content.
     *
     * @param string $markdown
     * @param InputRichMessageMedia[]|null $media Media referenced by the tg://photo?id= style links of the content
     * @param bool|null $isRtl
     * @return self
     */
    public static function fromMarkdown($markdown, ?array $media = null, $isRtl = null)
    {
        return new self(null, null, $markdown, $media, $isRtl);
    }

    /**
     * Check that exactly one of blocks, html and markdown is used.
     *
     * @return void
     * @throws InvalidArgumentException
     */
    public function assertValid()
    {
        $used = array_filter([
            'blocks' => null !== $this->blocks && [] !== $this->blocks,
            'html' => null !== $this->html,
            'markdown' => null !== $this->markdown,
        ]);

        if (count($used) !== 1) {
            throw new InvalidArgumentException(sprintf(
                '%s requires exactly one of the blocks, html or markdown fields, %s given',
                self::class,
                count($used) === 0 ? 'none' : implode(' and ', array_keys($used))
            ));
        }
    }

    /**
     * @return InputRichBlock[]|null
     */
    public function getBlocks()
    {
        return $this->blocks;
    }

    /**
     * @param InputRichBlock[]|null $blocks
     * @return void
     */
    public function setBlocks($blocks)
    {
        $this->blocks = $blocks;
    }

    /**
     * @param InputRichBlock $block
     * @return void
     */
    public function addBlock(InputRichBlock $block)
    {
        $this->blocks[] = $block;
    }

    /**
     * @return string|null
     */
    public function getHtml()
    {
        return $this->html;
    }

    /**
     * @param string|null $html
     * @return void
     */
    public function setHtml($html)
    {
        $this->html = $html;
    }

    /**
     * @return string|null
     */
    public function getMarkdown()
    {
        return $this->markdown;
    }

    /**
     * @param string|null $markdown
     * @return void
     */
    public function setMarkdown($markdown)
    {
        $this->markdown = $markdown;
    }

    /**
     * @return InputRichMessageMedia[]|null
     */
    public function getMedia()
    {
        return $this->media;
    }

    /**
     * @param InputRichMessageMedia[]|null $media
     * @return void
     */
    public function setMedia($media)
    {
        $this->media = $media;
    }

    /**
     * @param InputRichMessageMedia $media
     * @return void
     */
    public function addMedia(InputRichMessageMedia $media)
    {
        $this->media[] = $media;
    }

    /**
     * @return bool|null
     */
    public function getIsRtl()
    {
        return $this->isRtl;
    }

    /**
     * @param bool|null $isRtl
     * @return void
     */
    public function setIsRtl($isRtl)
    {
        $this->isRtl = $isRtl;
    }

    /**
     * @return bool|null
     */
    public function getSkipEntityDetection()
    {
        return $this->skipEntityDetection;
    }

    /**
     * @param bool|null $skipEntityDetection
     * @return void
     */
    public function setSkipEntityDetection($skipEntityDetection)
    {
        $this->skipEntityDetection = $skipEntityDetection;
    }
}
