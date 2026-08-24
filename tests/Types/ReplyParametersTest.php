<?php

namespace TelegramBot\Api\Test\Types;

use TelegramBot\Api\InvalidArgumentException;
use TelegramBot\Api\Test\AbstractTypeTest;
use TelegramBot\Api\Types\ReplyParameters;

class ReplyParametersTest extends AbstractTypeTest
{
    protected static function getType()
    {
        return ReplyParameters::class;
    }

    public static function getMinResponse()
    {
        return [
            'message_id' => 1,
        ];
    }

    public static function getFullResponse()
    {
        return [
            'message_id' => 1,
            'ephemeral_message_id' => 55,
            'chat_id' => 123,
            'allow_sending_without_reply' => true,
            'quote' => 'quote',
            'quote_parse_mode' => 'HTML',
            'quote_entities' => [
                MessageEntityTest::getMinResponse(),
            ],
            'quote_position' => 2,
        ];
    }

    /**
     * @param ReplyParameters $item
     * @return void
     */
    protected function assertMinItem($item)
    {
        $this->assertEquals(1, $item->getMessageId());

        $this->assertNull($item->getEphemeralMessageId());
        $this->assertNull($item->getChatId());
        $this->assertNull($item->getAllowSendingWithoutReply());
        $this->assertNull($item->getQuote());
        $this->assertNull($item->getQuoteParseMode());
        $this->assertNull($item->getQuoteEntities());
        $this->assertNull($item->getQuotePosition());
    }

    /**
     * @param ReplyParameters $item
     * @return void
     */
    protected function assertFullItem($item)
    {
        $this->assertEquals(1, $item->getMessageId());
        $this->assertEquals(55, $item->getEphemeralMessageId());
        $this->assertEquals(123, $item->getChatId());
        $this->assertTrue($item->getAllowSendingWithoutReply());
        $this->assertEquals('quote', $item->getQuote());
        $this->assertEquals('HTML', $item->getQuoteParseMode());
        $this->assertEquals([MessageEntityTest::createMinInstance()], $item->getQuoteEntities());
        $this->assertEquals(2, $item->getQuotePosition());
    }

    /**
     * An ephemeral message is replied to by ephemeral_message_id alone, without message_id.
     */
    public function testFromResponseWithoutMessageId()
    {
        $item = ReplyParameters::fromResponse(['ephemeral_message_id' => 55]);

        $this->assertNull($item->getMessageId());
        $this->assertEquals(55, $item->getEphemeralMessageId());
        $this->assertSame('{"ephemeral_message_id":55}', $item->toJson());
    }

    public function testEphemeralMessageIdIsOmittedWhenNotSet()
    {
        $item = static::createMinInstance();

        $this->assertSame('{"message_id":1}', $item->toJson());
    }

    /**
     * One of message_id / ephemeral_message_id is required.
     */
    public function testFromResponseWithoutEitherMessageIdThrows()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('One of the following parameters is required: message_id, ephemeral_message_id');

        ReplyParameters::fromResponse(['quote' => 'quote']);
    }

    public function testFromResponseWithBothMessageIdsIsAccepted()
    {
        $item = ReplyParameters::fromResponse(['message_id' => 1, 'ephemeral_message_id' => 55]);

        $this->assertEquals(1, $item->getMessageId());
        $this->assertEquals(55, $item->getEphemeralMessageId());
    }
}
