<?php

namespace TelegramBot\Api\Test\Types;

use TelegramBot\Api\Test\AbstractTypeTest;
use TelegramBot\Api\Types\KeyboardButton;
use TelegramBot\Api\Types\KeyboardButtonPollType;
use TelegramBot\Api\Types\ReplyKeyboardMarkup;

class ReplyKeyboardMarkupTest extends AbstractTypeTest
{
    protected static function getType()
    {
        return ReplyKeyboardMarkup::class;
    }

    public static function getMinResponse()
    {
        return [
            'keyboard' => [['one', 'two']],
        ];
    }

    public static function getFullResponse()
    {
        return [
            'keyboard' => [['one', 'two']],
            'one_time_keyboard' => true,
            'resize_keyboard' => true,
            'selective' => true,
            'is_persistent' => true,
            'input_field_placeholder' => 'input_field_placeholder',
        ];
    }

    /**
     * @param ReplyKeyboardMarkup $item
     * @return void
     */
    protected function assertMinItem($item)
    {
        $this->assertEquals([['one', 'two']], $item->getKeyboard());
        $this->assertNull($item->isOneTimeKeyboard());
        $this->assertNull($item->isResizeKeyboard());
        $this->assertNull($item->isSelective());
        $this->assertNull($item->getIsPersistent());
        $this->assertNull($item->getInputFieldPlaceholder());
    }

    /**
     * @param ReplyKeyboardMarkup $item
     * @return void
     */
    protected function assertFullItem($item)
    {
        $this->assertEquals([['one', 'two']], $item->getKeyboard());
        $this->assertEquals(true, $item->isOneTimeKeyboard());
        $this->assertEquals(true, $item->isResizeKeyboard());
        $this->assertEquals(true, $item->isSelective());
        $this->assertEquals(true, $item->getIsPersistent());
        $this->assertEquals('input_field_placeholder', $item->getInputFieldPlaceholder());
    }

    public function testConstructor()
    {
        $item = new ReplyKeyboardMarkup([['one', 'two']]);

        $this->assertEquals([['one', 'two']], $item->getKeyboard());
        $this->assertNull($item->isOneTimeKeyboard());
        $this->assertNull($item->isResizeKeyboard());
        $this->assertNull($item->isSelective());
        $this->assertNull($item->getIsPersistent());
        $this->assertNull($item->getInputFieldPlaceholder());
    }

    public function testConstructor2()
    {
        $item = new ReplyKeyboardMarkup([['one', 'two']], true);

        $this->assertEquals([['one', 'two']], $item->getKeyboard());
        $this->assertEquals(true, $item->isOneTimeKeyboard());
        $this->assertNull($item->isResizeKeyboard());
        $this->assertNull($item->isSelective());
        $this->assertNull($item->getIsPersistent());
        $this->assertNull($item->getInputFieldPlaceholder());
    }

    public function testConstructor3()
    {
        $item = new ReplyKeyboardMarkup([['one', 'two']], true, true);

        $this->assertEquals([['one', 'two']], $item->getKeyboard());
        $this->assertEquals(true, $item->isOneTimeKeyboard());
        $this->assertEquals(true, $item->isResizeKeyboard());
        $this->assertNull($item->isSelective());
        $this->assertNull($item->getIsPersistent());
        $this->assertNull($item->getInputFieldPlaceholder());
    }

    public function testConstructor4()
    {
        $item = new ReplyKeyboardMarkup([['one', 'two']], true, true, true);

        $this->assertEquals([['one', 'two']], $item->getKeyboard());
        $this->assertEquals(true, $item->isOneTimeKeyboard());
        $this->assertEquals(true, $item->isResizeKeyboard());
        $this->assertEquals(true, $item->isSelective());
        $this->assertNull($item->getIsPersistent());
        $this->assertNull($item->getInputFieldPlaceholder());
    }

    public function testConstructor5()
    {
        $item = new ReplyKeyboardMarkup([['one', 'two']], true, true, true, true);

        $this->assertEquals([['one', 'two']], $item->getKeyboard());
        $this->assertEquals(true, $item->isOneTimeKeyboard());
        $this->assertEquals(true, $item->isResizeKeyboard());
        $this->assertEquals(true, $item->isSelective());
        $this->assertEquals(true, $item->getIsPersistent());
        $this->assertNull($item->getInputFieldPlaceholder());
    }

    public function testConstructor6()
    {
        $item = new ReplyKeyboardMarkup([['one', 'two']], true, true, true, true, 'input_field_placeholder');

        $this->assertEquals([['one', 'two']], $item->getKeyboard());
        $this->assertEquals(true, $item->isOneTimeKeyboard());
        $this->assertEquals(true, $item->isResizeKeyboard());
        $this->assertEquals(true, $item->isSelective());
        $this->assertEquals(true, $item->getIsPersistent());
        $this->assertEquals('input_field_placeholder', $item->getInputFieldPlaceholder());
    }

    public function testToJsonSerializesButtonObjects()
    {
        $contact = new KeyboardButton();
        $contact->setText('Share contact');
        $contact->setIconCustomEmojiId('5368324170671202286');
        $contact->setStyle('primary');
        $contact->setRequestContact(true);

        $poll = new KeyboardButton();
        $poll->setText('Create quiz');
        $poll->setRequestPoll(KeyboardButtonPollType::fromResponse(['type' => 'quiz']));

        $markup = new ReplyKeyboardMarkup([[$contact], [$poll, ['text' => 'Plain']]], true);

        $this->assertSame(
            [
                'keyboard' => [
                    [['text' => 'Share contact', 'icon_custom_emoji_id' => '5368324170671202286', 'style' => 'primary', 'request_contact' => true]],
                    [['text' => 'Create quiz', 'request_poll' => ['type' => 'quiz']], ['text' => 'Plain']],
                ],
                'one_time_keyboard' => true,
            ],
            $markup->toJson(true)
        );
        $this->assertSame(
            '{"keyboard":[[{"text":"Share contact","icon_custom_emoji_id":"5368324170671202286","style":"primary",'
            . '"request_contact":true}],[{"text":"Create quiz","request_poll":{"type":"quiz"}},{"text":"Plain"}]],'
            . '"one_time_keyboard":true}',
            $markup->toJson()
        );
    }
}
