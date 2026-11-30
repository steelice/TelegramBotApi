<?php

namespace TelegramBot\Api\Test\Types;

use TelegramBot\Api\Test\AbstractTypeTest;
use TelegramBot\Api\Types\MessageReactionCountUpdated;
use TelegramBot\Api\Types\ReactionCount;
use TelegramBot\Api\Types\ReactionTypeEmoji;
use TelegramBot\Api\Types\ReactionTypePaid;

class MessageReactionCountUpdatedTest extends AbstractTypeTest
{
    protected static function getType()
    {
        return MessageReactionCountUpdated::class;
    }

    public static function getMinResponse()
    {
        return [
            'chat' => ChatTest::getMinResponse(),
            'message_id' => 1,
            'date' => 1682343644,
            'reactions' => [
                ['type' => ReactionTypeEmojiTest::getMinResponse(), 'total_count' => 3],
            ]
        ];
    }

    public static function getFullResponse()
    {
        return [
            'chat' => ChatTest::getFullResponse(),
            'message_id' => 1,
            'date' => 1682343644,
            'reactions' => [
                ['type' => ReactionTypeEmojiTest::getFullResponse(), 'total_count' => 3],
                ['type' => ['type' => 'paid'], 'total_count' => 1],
            ]
        ];
    }

    protected function assertMinItem($item)
    {
        $this->assertEquals(ChatTest::createMinInstance(), $item->getChat());
        $this->assertEquals(1, $item->getMessageId());
        $this->assertEquals(1682343644, $item->getDate());
        $this->assertReactionCount($item->getReactions()[0], ReactionTypeEmoji::class, 3);
        $this->assertSame('👍', $item->getReactions()[0]->getType()->getEmoji());
    }

    protected function assertFullItem($item)
    {
        $this->assertEquals(ChatTest::createFullInstance(), $item->getChat());
        $this->assertEquals(1, $item->getMessageId());
        $this->assertEquals(1682343644, $item->getDate());
        $this->assertCount(2, $item->getReactions());
        $this->assertReactionCount($item->getReactions()[0], ReactionTypeEmoji::class, 3);
        $this->assertReactionCount($item->getReactions()[1], ReactionTypePaid::class, 1);
    }

    /**
     * @param mixed $reactionCount
     * @param class-string $typeClass
     * @param int $totalCount
     * @return void
     */
    private function assertReactionCount($reactionCount, $typeClass, $totalCount)
    {
        $this->assertInstanceOf(ReactionCount::class, $reactionCount);
        $this->assertInstanceOf($typeClass, $reactionCount->getType());
        $this->assertSame($totalCount, $reactionCount->getTotalCount());
    }
}
