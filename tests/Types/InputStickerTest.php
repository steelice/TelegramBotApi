<?php

namespace TelegramBot\Api\Test\Types;

use TelegramBot\Api\Test\AbstractTypeTest;
use TelegramBot\Api\Types\InputSticker;
use TelegramBot\Api\Types\MaskPosition;

class InputStickerTest extends AbstractTypeTest
{
    protected static function getType()
    {
        return InputSticker::class;
    }

    public static function getMinResponse()
    {
        return [
            'sticker' => 'attach://flag1',
            'format' => 'static',
            'emoji_list' => ['🇺🇦'],
        ];
    }

    public static function getFullResponse()
    {
        return [
            'sticker' => 'attach://flag1',
            'format' => 'static',
            'emoji_list' => ['🇺🇦', '💙'],
            'mask_position' => MaskPositionTest::getMinResponse(),
            'keywords' => ['ukraine', 'flag'],
        ];
    }

    /**
     * @param InputSticker $item
     * @return void
     */
    protected function assertMinItem($item)
    {
        $this->assertSame('attach://flag1', $item->getSticker());
        $this->assertSame('static', $item->getFormat());
        $this->assertSame(['🇺🇦'], $item->getEmojiList());
        $this->assertNull($item->getMaskPosition());
        $this->assertNull($item->getKeywords());
    }

    /**
     * @param InputSticker $item
     * @return void
     */
    protected function assertFullItem($item)
    {
        $this->assertSame('attach://flag1', $item->getSticker());
        $this->assertSame('static', $item->getFormat());
        $this->assertSame(['🇺🇦', '💙'], $item->getEmojiList());
        $this->assertEquals(MaskPositionTest::createMinInstance(), $item->getMaskPosition());
        $this->assertSame(['ukraine', 'flag'], $item->getKeywords());
    }

    public function testToJsonWithAllFields()
    {
        $maskPosition = MaskPosition::fromResponse(['point' => 'forehead', 'x_shift' => 0.5, 'y_shift' => -1.5, 'scale' => 1.25]);
        $sticker = new InputSticker('attach://flag1', 'static', ['🇺🇦', '💙'], $maskPosition, ['ukraine', 'flag']);

        $this->assertSame([
            'sticker' => 'attach://flag1',
            'format' => 'static',
            'emoji_list' => ['🇺🇦', '💙'],
            'mask_position' => ['point' => 'forehead', 'x_shift' => 0.5, 'y_shift' => -1.5, 'scale' => 1.25],
            'keywords' => ['ukraine', 'flag'],
        ], $sticker->toJson(true));
        $this->assertSame($sticker->toJson(true), json_decode($sticker->toJson(), true));
    }

    public function testToJsonOmitsOptionalFieldsThatAreNotSet()
    {
        $sticker = new InputSticker('CAACAgIAAxkBAAEC', 'video', ['🔥']);

        $this->assertSame([
            'sticker' => 'CAACAgIAAxkBAAEC',
            'format' => 'video',
            'emoji_list' => ['🔥'],
        ], $sticker->toJson(true));
    }

    public function testToJsonSendsEmptyKeywordsList()
    {
        $sticker = new InputSticker('https://example.com/flag.png', 'static', ['🏳️'], null, []);
        $json = $sticker->toJson();

        $this->assertIsString($json);
        $this->assertStringEndsWith(',"keywords":[]}', $json);
        $this->assertSame(
            ['sticker' => 'https://example.com/flag.png', 'format' => 'static', 'emoji_list' => ['🏳️'], 'keywords' => []],
            json_decode($json, true)
        );
    }

    public function testListsAreAlwaysSerializedAsJsonArrays()
    {
        $sticker = new InputSticker('file_id', 'animated', ['a' => '😀', 'b' => '😃'], null, [2 => 'smile']);
        $json = $sticker->toJson();

        $this->assertIsString($json);
        $this->assertStringContainsString('"emoji_list":["', $json);
        $this->assertStringEndsWith(',"keywords":["smile"]}', $json);
        $this->assertSame(
            ['sticker' => 'file_id', 'format' => 'animated', 'emoji_list' => ['😀', '😃'], 'keywords' => ['smile']],
            json_decode($json, true)
        );
    }

    public function testBuiltWithSetters()
    {
        $sticker = new InputSticker();
        $sticker->setSticker('attach://x');
        $sticker->setFormat('static');
        $sticker->setEmojiList(['⭐']);
        $sticker->setKeywords(['star']);

        $this->assertSame(
            ['sticker' => 'attach://x', 'format' => 'static', 'emoji_list' => ['⭐'], 'keywords' => ['star']],
            $sticker->toJson(true)
        );

        $sticker->setKeywords(null);

        $this->assertSame(
            ['sticker' => 'attach://x', 'format' => 'static', 'emoji_list' => ['⭐']],
            $sticker->toJson(true)
        );
    }
}
