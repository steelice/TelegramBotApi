<?php

namespace TelegramBot\Api\Test\Types;

use PHPUnit\Framework\TestCase;
use TelegramBot\Api\Types\BackgroundFill;
use TelegramBot\Api\Types\BackgroundFillFreeformGradient;
use TelegramBot\Api\Types\BackgroundFillGradient;
use TelegramBot\Api\Types\BackgroundFillSolid;
use TelegramBot\Api\Types\BackgroundType;
use TelegramBot\Api\Types\BackgroundTypeChatTheme;
use TelegramBot\Api\Types\BackgroundTypeFill;
use TelegramBot\Api\Types\BackgroundTypePattern;
use TelegramBot\Api\Types\BackgroundTypeWallpaper;
use TelegramBot\Api\Types\ChatBackground;
use TelegramBot\Api\Types\Document;
use TelegramBot\Api\Types\Update;

/**
 * BackgroundType and BackgroundFill are polymorphic: decoding them used to instantiate the base class directly,
 * so every `chat_background_set` service message crashed the whole update.
 */
class ChatBackgroundTest extends TestCase
{
    private const DOCUMENT = [
        'file_id' => 'testFileId1',
        'file_unique_id' => 'testFileUniqueId1',
    ];

    public function testUpdateWithChatBackgroundSetDecodes()
    {
        $update = Update::fromResponse([
            'update_id' => 1,
            'message' => [
                'message_id' => 7,
                'date' => 1700000000,
                'chat' => ['id' => -100123, 'type' => 'supergroup', 'title' => 'Chat'],
                'from' => ['id' => 42, 'is_bot' => false, 'first_name' => 'User'],
                'chat_background_set' => [
                    'type' => [
                        'type' => 'fill',
                        'fill' => ['type' => 'solid', 'color' => 0xffffff],
                        'dark_theme_dimming' => 30,
                    ],
                ],
            ],
        ]);

        $background = $update->getMessage()->getChatBackgroundSet();
        $this->assertInstanceOf(ChatBackground::class, $background);
        $this->assertInstanceOf(BackgroundTypeFill::class, $background->getType());
        $this->assertInstanceOf(BackgroundFillSolid::class, $background->getType()->getFill());
        $this->assertSame(0xffffff, $background->getType()->getFill()->getColor());
    }

    public function testFillType()
    {
        $type = BackgroundType::fromResponse([
            'type' => 'fill',
            'fill' => ['type' => 'gradient', 'top_color' => 1, 'bottom_color' => 2, 'rotation_angle' => 45],
            'dark_theme_dimming' => 30,
        ]);

        $this->assertInstanceOf(BackgroundTypeFill::class, $type);
        $this->assertSame('fill', $type->getType());
        $this->assertSame(30, $type->getDarkThemeDimming());
        $this->assertInstanceOf(BackgroundFillGradient::class, $type->getFill());
        $this->assertSame(45, $type->getFill()->getRotationAngle());
    }

    public function testWallpaperType()
    {
        $type = BackgroundType::fromResponse([
            'type' => 'wallpaper',
            'document' => self::DOCUMENT,
            'dark_theme_dimming' => 10,
            'is_blurred' => true,
        ]);

        $this->assertInstanceOf(BackgroundTypeWallpaper::class, $type);
        $this->assertInstanceOf(Document::class, $type->getDocument());
        $this->assertTrue($type->getIsBlurred());
    }

    public function testPatternType()
    {
        $type = BackgroundType::fromResponse([
            'type' => 'pattern',
            'document' => self::DOCUMENT,
            'fill' => ['type' => 'freeform_gradient', 'colors' => [1, 2, 3]],
            'intensity' => 50,
        ]);

        $this->assertInstanceOf(BackgroundTypePattern::class, $type);
        $this->assertInstanceOf(BackgroundFillFreeformGradient::class, $type->getFill());
        $this->assertSame([1, 2, 3], $type->getFill()->getColors());
        $this->assertSame(50, $type->getIntensity());
    }

    public function testChatThemeType()
    {
        $type = BackgroundType::fromResponse(['type' => 'chat_theme', 'theme_name' => '🎄']);

        $this->assertInstanceOf(BackgroundTypeChatTheme::class, $type);
        $this->assertSame('🎄', $type->getThemeName());
    }

    public function testUnknownTypesDecodeToTheBaseClass()
    {
        $type = BackgroundType::fromResponse(['type' => 'something_new', 'extra' => 1]);
        $this->assertSame(BackgroundType::class, get_class($type));
        $this->assertSame('something_new', $type->getType());

        $fill = BackgroundFill::fromResponse(['type' => 'something_new']);
        $this->assertSame(BackgroundFill::class, get_class($fill));
        $this->assertSame('something_new', $fill->getType());
    }

    public function testConcreteClassDecodesItself()
    {
        $this->assertInstanceOf(
            BackgroundTypeChatTheme::class,
            BackgroundTypeChatTheme::fromResponse(['type' => 'chat_theme', 'theme_name' => '🎄'])
        );
        $this->assertInstanceOf(
            BackgroundFillSolid::class,
            BackgroundFillSolid::fromResponse(['type' => 'solid', 'color' => 1])
        );
    }

    public function testRoundTripToJson()
    {
        $data = [
            'type' => 'pattern',
            'document' => self::DOCUMENT,
            'fill' => ['type' => 'solid', 'color' => 5],
            'intensity' => 50,
        ];

        $this->assertSame($data, BackgroundType::fromResponse($data)->toJson(true));
    }
}
