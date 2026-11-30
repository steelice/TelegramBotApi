<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\TypeInterface;

/**
 * Class RichText
 * This object represents a rich formatted text. It can be either a String for plain text,
 * an Array of RichText, or any of the RichText* entities.
 *
 * An unknown entity type is decoded into this very class so that a rich message sent by a newer
 * Bot API version never breaks the parsing of an update.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichText extends AbstractRichType implements TypeInterface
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
     * Entity types to the class decoding them
     *
     * @var array<string, class-string<RichText>>
     */
    protected static $types = [
        'bold' => RichTextBold::class,
        'italic' => RichTextItalic::class,
        'underline' => RichTextUnderline::class,
        'strikethrough' => RichTextStrikethrough::class,
        'spoiler' => RichTextSpoiler::class,
        'date_time' => RichTextDateTime::class,
        'text_mention' => RichTextTextMention::class,
        'subscript' => RichTextSubscript::class,
        'superscript' => RichTextSuperscript::class,
        'marked' => RichTextMarked::class,
        'code' => RichTextCode::class,
        'custom_emoji' => RichTextCustomEmoji::class,
        'mathematical_expression' => RichTextMathematicalExpression::class,
        'url' => RichTextUrl::class,
        'email_address' => RichTextEmailAddress::class,
        'phone_number' => RichTextPhoneNumber::class,
        'bank_card_number' => RichTextBankCardNumber::class,
        'mention' => RichTextMention::class,
        'hashtag' => RichTextHashtag::class,
        'cashtag' => RichTextCashtag::class,
        'bot_command' => RichTextBotCommand::class,
        'button' => RichTextButton::class,
        'anchor' => RichTextAnchor::class,
        'anchor_link' => RichTextAnchorLink::class,
        'reference' => RichTextReference::class,
        'reference_link' => RichTextReferenceLink::class,
    ];

    /**
     * Type of the rich text
     *
     * @var string
     */
    protected $type;

    /**
     * Decode a rich text: a plain string, a list of rich texts or a single rich text entity.
     *
     * @param string|array $data
     * @return string|array|RichText
     *
     * @psalm-suppress LessSpecificImplementedReturnType
     * @psalm-suppress ImplementedReturnTypeMismatch
     */
    public static function fromResponse($data)
    {
        if (!is_array($data)) {
            return $data;
        }

        if (!isset($data['type']) || !is_string($data['type'])) {
            return array_map(static function ($item) {
                return self::fromResponse($item);
            }, $data);
        }

        $class = isset(self::$types[$data['type']]) ? self::$types[$data['type']] : self::class;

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
