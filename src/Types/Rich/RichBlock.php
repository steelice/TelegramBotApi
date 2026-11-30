<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\TypeInterface;

/**
 * Class RichBlock
 * This object represents a block in a rich formatted message.
 *
 * An unknown block type is decoded into this very class so that a rich message sent by a newer
 * Bot API version never breaks the parsing of an update.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichBlock extends AbstractRichType implements TypeInterface
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
    ];

    /**
     * Block types to the class decoding them
     *
     * @var array<string, class-string<RichBlock>>
     */
    protected static $types = [
        'paragraph' => RichBlockParagraph::class,
        'heading' => RichBlockSectionHeading::class,
        'pre' => RichBlockPreformatted::class,
        'footer' => RichBlockFooter::class,
        'divider' => RichBlockDivider::class,
        'mathematical_expression' => RichBlockMathematicalExpression::class,
        'anchor' => RichBlockAnchor::class,
        'list' => RichBlockList::class,
        'blockquote' => RichBlockBlockQuotation::class,
        'expandable_blockquote' => RichBlockExpandableBlockQuotation::class,
        'pullquote' => RichBlockPullQuotation::class,
        'collage' => RichBlockCollage::class,
        'slideshow' => RichBlockSlideshow::class,
        'table' => RichBlockTable::class,
        'details' => RichBlockDetails::class,
        'map' => RichBlockMap::class,
        'buttons' => RichBlockButtons::class,
        'animation' => RichBlockAnimation::class,
        'audio' => RichBlockAudio::class,
        'document' => RichBlockDocument::class,
        'photo' => RichBlockPhoto::class,
        'video' => RichBlockVideo::class,
        'voice_note' => RichBlockVoiceNote::class,
        'thinking' => RichBlockThinking::class,
    ];

    /**
     * Type of the block
     *
     * @var string
     */
    protected $type;

    /**
     * @param array $data
     * @return RichBlock
     *
     * @psalm-suppress LessSpecificImplementedReturnType
     */
    public static function fromResponse($data)
    {
        self::validate($data);

        $class = isset(static::$types[$data['type']]) ? static::$types[$data['type']] : static::class;

        /** @psalm-suppress UnsafeInstantiation */
        $instance = new $class();
        $instance->map($data);

        return $instance;
    }

    /**
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @param string $type
     * @return void
     */
    public function setType($type)
    {
        $this->type = $type;
    }
}
