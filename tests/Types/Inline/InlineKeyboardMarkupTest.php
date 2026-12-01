<?php

namespace TelegramBot\Api\Test\Types\Inline;

use TelegramBot\Api\Test\AbstractTypeTest;
use TelegramBot\Api\Types\CopyTextButton;
use TelegramBot\Api\Types\DisabledButton;
use TelegramBot\Api\Types\Inline\InlineKeyboardButton;
use TelegramBot\Api\Types\Inline\InlineKeyboardMarkup;

class InlineKeyboardMarkupTest extends AbstractTypeTest
{
    protected static function getType()
    {
        return InlineKeyboardMarkup::class;
    }

    public static function getMinResponse()
    {
        return [
            'inline_keyboard' => [
                [
                    ['url' => 'http://test.com', 'text' => 'Link'],
                    ['url' => 'http://test.com', 'text' => 'Link'],
                ],
            ],
        ];
    }

    public static function getFullResponse()
    {
        return static::getMinResponse();
    }

    /**
     * @param InlineKeyboardMarkup $item
     * @return void
     */
    protected function assertMinItem($item)
    {
        $this->assertEquals([[['url' => 'http://test.com', 'text' => 'Link'], ['url' => 'http://test.com', 'text' => 'Link']]], $item->getInlineKeyboard());
    }

    /**
     * @param InlineKeyboardMarkup $item
     * @return void
     */
    protected function assertFullItem($item)
    {
        $this->assertMinItem($item);
    }

    public function testConstructor()
    {
        $item = new InlineKeyboardMarkup([[['url' => 'http://test.com', 'text' => 'Link'], ['url' => 'http://test.com', 'text' => 'Link']]]);

        $this->assertEquals([[['url' => 'http://test.com', 'text' => 'Link'], ['url' => 'http://test.com', 'text' => 'Link']]], $item->getInlineKeyboard());
    }

    public function testSetInlineKeyboard()
    {
        $item = new InlineKeyboardMarkup([[['url' => 'http://test.com', 'text' => 'Link'], ['url' => 'http://test.com', 'text' => 'Link']]]);
        $item->setInlineKeyboard([[['url' => 'http://test.com', 'text' => 'Link']]]);

        $this->assertEquals([[['url' => 'http://test.com', 'text' => 'Link']]], $item->getInlineKeyboard());
    }

    public function testToJsonSerializesButtonObjects()
    {
        $confirm = new InlineKeyboardButton();
        $confirm->setText('Confirm');
        $confirm->setIconCustomEmojiId('5368324170671202286');
        $confirm->setStyle('success');
        $confirm->setCallbackData('confirm');

        $copy = new InlineKeyboardButton();
        $copy->setText('Copy');
        $copy->setCopyText(CopyTextButton::fromResponse(['text' => 'promo-code']));

        $disabled = new InlineKeyboardButton();
        $disabled->setText('Sold out');
        $disabled->setDisabled(new DisabledButton());

        $markup = new InlineKeyboardMarkup([
            [$confirm, ['text' => 'Raw', 'url' => 'https://example.com']],
            [$copy, $disabled],
        ]);

        $this->assertSame(
            '{"inline_keyboard":['
            . '[{"text":"Confirm","icon_custom_emoji_id":"5368324170671202286","style":"success","callback_data":"confirm"},'
            . '{"text":"Raw","url":"https:\\/\\/example.com"}],'
            . '[{"text":"Copy","copy_text":{"text":"promo-code"}},{"text":"Sold out","disabled":{}}]'
            . ']}',
            $markup->toJson()
        );
    }

    public function testInnerToJsonReturnsPlainArrays()
    {
        $button = new InlineKeyboardButton();
        $button->setText('Open');
        $button->setUrl('https://example.com');

        $markup = new InlineKeyboardMarkup([[$button]]);

        $this->assertSame(
            ['inline_keyboard' => [[['text' => 'Open', 'url' => 'https://example.com']]]],
            $markup->toJson(true)
        );
    }
}
