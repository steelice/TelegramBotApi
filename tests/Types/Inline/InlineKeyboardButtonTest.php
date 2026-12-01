<?php

namespace TelegramBot\Api\Test\Types\Inline;

use TelegramBot\Api\Test\AbstractTypeTest;
use TelegramBot\Api\Types\Inline\InlineKeyboardButton;

class InlineKeyboardButtonTest extends AbstractTypeTest
{
    protected static function getType()
    {
        return InlineKeyboardButton::class;
    }

    public static function getMinResponse()
    {
        return [
            'text' => 'Open',
            'url' => 'https://example.com',
        ];
    }

    public static function getFullResponse()
    {
        return [
            'text' => 'Open',
            'icon_custom_emoji_id' => '5368324170671202286',
            'style' => 'primary',
            'url' => 'https://example.com',
        ];
    }

    /**
     * @param InlineKeyboardButton $item
     * @return void
     */
    protected function assertMinItem($item)
    {
        $this->assertSame('Open', $item->getText());
        $this->assertSame('https://example.com', $item->getUrl());
        $this->assertNull($item->getIconCustomEmojiId());
        $this->assertNull($item->getStyle());
    }

    /**
     * @param InlineKeyboardButton $item
     * @return void
     */
    protected function assertFullItem($item)
    {
        $this->assertSame('Open', $item->getText());
        $this->assertSame('https://example.com', $item->getUrl());
        $this->assertSame('5368324170671202286', $item->getIconCustomEmojiId());
        $this->assertSame('primary', $item->getStyle());
    }

    public function testToJsonContainsIconCustomEmojiIdAndStyle()
    {
        $button = new InlineKeyboardButton();
        $button->setText('Confirm');
        $button->setIconCustomEmojiId('5368324170671202286');
        $button->setStyle('success');
        $button->setCallbackData('confirm');

        $this->assertSame(
            [
                'text' => 'Confirm',
                'icon_custom_emoji_id' => '5368324170671202286',
                'style' => 'success',
                'callback_data' => 'confirm',
            ],
            $button->toJson(true)
        );
        $this->assertSame(
            '{"text":"Confirm","icon_custom_emoji_id":"5368324170671202286","style":"success","callback_data":"confirm"}',
            $button->toJson()
        );
    }

    public function testToJsonOmitsIconCustomEmojiIdAndStyleWhenNotSet()
    {
        $button = InlineKeyboardButton::fromResponse(self::getMinResponse());

        $this->assertSame('{"text":"Open","url":"https:\/\/example.com"}', $button->toJson());
    }
}
