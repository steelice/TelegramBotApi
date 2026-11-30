<?php

namespace TelegramBot\Api\Types;

use TelegramBot\Api\BaseType;
use TelegramBot\Api\TypeInterface;

/**
 * Class BackgroundFill
 * This object describes the way a background is filled based on the selected colors.
 *
 * Decoding the base class picks the concrete fill by the `type` field. A fill this library does not know yet
 * decodes to the base class itself (with just `type`), so a new fill kind never breaks a whole update.
 *
 * @package TelegramBot\Api\Types
 */
class BackgroundFill extends BaseType implements TypeInterface
{
    /**
     * @var array<string, class-string<BackgroundFill>>
     */
    private const TYPES = [
        'solid' => BackgroundFillSolid::class,
        'gradient' => BackgroundFillGradient::class,
        'freeform_gradient' => BackgroundFillFreeformGradient::class,
    ];

    protected static $requiredParams = ['type'];

    protected static $map = [
        'type' => true,
    ];

    /**
     * Type of the background fill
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
