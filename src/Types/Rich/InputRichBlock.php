<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\TypeInterface;

/**
 * Class InputRichBlock
 * This object represents a block in a rich formatted message to be sent.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichBlock extends AbstractRichType implements TypeInterface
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
     * @var array<string, class-string<InputRichBlock>>
     */
    protected static $types = [
        'paragraph' => InputRichBlockParagraph::class,
        'heading' => InputRichBlockSectionHeading::class,
        'pre' => InputRichBlockPreformatted::class,
        'footer' => InputRichBlockFooter::class,
        'divider' => InputRichBlockDivider::class,
        'mathematical_expression' => InputRichBlockMathematicalExpression::class,
        'anchor' => InputRichBlockAnchor::class,
        'list' => InputRichBlockList::class,
        'blockquote' => InputRichBlockBlockQuotation::class,
        'expandable_blockquote' => InputRichBlockExpandableBlockQuotation::class,
        'pullquote' => InputRichBlockPullQuotation::class,
        'collage' => InputRichBlockCollage::class,
        'slideshow' => InputRichBlockSlideshow::class,
        'table' => InputRichBlockTable::class,
        'details' => InputRichBlockDetails::class,
        'map' => InputRichBlockMap::class,
        'buttons' => InputRichBlockButtons::class,
        'animation' => InputRichBlockAnimation::class,
        'audio' => InputRichBlockAudio::class,
        'document' => InputRichBlockDocument::class,
        'photo' => InputRichBlockPhoto::class,
        'video' => InputRichBlockVideo::class,
        'voice_note' => InputRichBlockVoiceNote::class,
        'thinking' => InputRichBlockThinking::class,
    ];

    /**
     * Type of the block
     *
     * @var string
     */
    protected $type;

    /**
     * @param array $data
     * @return InputRichBlock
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
