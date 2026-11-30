<?php

namespace TelegramBot\Api\Types;

use TelegramBot\Api\BaseType;
use TelegramBot\Api\TypeInterface;

/**
 * Class BackgroundType
 * This object describes the type of a background.
 *
 * Decoding the base class picks the concrete type by the `type` field. A type this library does not know yet
 * decodes to the base class itself (with just `type`), so a new background kind never breaks a whole update.
 *
 * @package TelegramBot\Api\Types
 */
class BackgroundType extends BaseType implements TypeInterface
{
    /**
     * @var array<string, class-string<BackgroundType>>
     */
    private const TYPES = [
        'fill' => BackgroundTypeFill::class,
        'wallpaper' => BackgroundTypeWallpaper::class,
        'pattern' => BackgroundTypePattern::class,
        'chat_theme' => BackgroundTypeChatTheme::class,
    ];

    protected static $requiredParams = ['type'];

    protected static $map = [
        'type' => true,
    ];

    /**
     * Type of the background
     *
     * @var string
     */
    protected $type;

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

    /**
     * @psalm-suppress MoreSpecificReturnType,LessSpecificReturnStatement
     */
    public static function fromResponse($data)
    {
        if (static::class === self::class) {
            self::validate($data);
            $class = self::TYPES[$data['type']] ?? null;
            if ($class !== null) {
                return $class::fromResponse($data);
            }
        }

        return parent::fromResponse($data);
    }
}
