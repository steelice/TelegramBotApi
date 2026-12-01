<?php

namespace TelegramBot\Api\Test\Types;

use TelegramBot\Api\Test\AbstractTypeTest;
use TelegramBot\Api\Types\KeyboardButton;

class KeyboardButtonTest extends AbstractTypeTest
{
    protected static function getType()
    {
        return KeyboardButton::class;
    }

    public static function getMinResponse()
    {
        return [
            'text' => 'Share contact',
        ];
    }

    public static function getFullResponse()
    {
        return [
            'text' => 'Share contact',
            'icon_custom_emoji_id' => '5368324170671202286',
            'style' => 'success',
            'request_contact' => true,
        ];
    }

    /**
     * @param KeyboardButton $item
     * @return void
     */
    protected function assertMinItem($item)
    {
        $this->assertSame('Share contact', $item->getText());
        $this->assertNull($item->getIconCustomEmojiId());
        $this->assertNull($item->getStyle());
        $this->assertNull($item->getRequestContact());
    }

    /**
     * @param KeyboardButton $item
     * @return void
     */
    protected function assertFullItem($item)
    {
        $this->assertSame('Share contact', $item->getText());
        $this->assertSame('5368324170671202286', $item->getIconCustomEmojiId());
        $this->assertSame('success', $item->getStyle());
        $this->assertTrue($item->getRequestContact());
    }

    public function testToJsonContainsIconCustomEmojiIdAndStyle()
    {
        $button = new KeyboardButton();
        $button->setText('Delete');
        $button->setIconCustomEmojiId('5368324170671202286');
        $button->setStyle('danger');

        $this->assertSame(
            ['text' => 'Delete', 'icon_custom_emoji_id' => '5368324170671202286', 'style' => 'danger'],
            $button->toJson(true)
        );
        $this->assertSame(
            '{"text":"Delete","icon_custom_emoji_id":"5368324170671202286","style":"danger"}',
            $button->toJson()
        );
    }

    public function testToJsonOmitsIconCustomEmojiIdAndStyleWhenNotSet()
    {
        $button = KeyboardButton::fromResponse(self::getMinResponse());

        $this->assertSame('{"text":"Share contact"}', $button->toJson());
    }
}
