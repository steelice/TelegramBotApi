<?php

namespace TelegramBot\Api\Test\Types;

use PHPUnit\Framework\TestCase;
use TelegramBot\Api\Types\ArrayOfReactionType;
use TelegramBot\Api\Types\ReactionCount;
use TelegramBot\Api\Types\ReactionType;
use TelegramBot\Api\Types\ReactionTypeCustomEmoji;
use TelegramBot\Api\Types\ReactionTypeEmoji;
use TelegramBot\Api\Types\ReactionTypePaid;

/**
 * ReactionType used to be abstract without its own fromResponse(), so decoding it crashed with
 * "Cannot instantiate abstract class".
 */
class ReactionTypeTest extends TestCase
{
    public function testFromResponsePicksTheConcreteType()
    {
        $emoji = ReactionType::fromResponse(['type' => 'emoji', 'emoji' => '👍']);
        $customEmoji = ReactionType::fromResponse(['type' => 'custom_emoji', 'custom_emoji_id' => '5368324170671202286']);
        $paid = ReactionType::fromResponse(['type' => 'paid']);

        $this->assertInstanceOf(ReactionTypeEmoji::class, $emoji);
        $this->assertSame('👍', $emoji->getEmoji());
        $this->assertInstanceOf(ReactionTypeCustomEmoji::class, $customEmoji);
        $this->assertSame('5368324170671202286', $customEmoji->getCustomEmojiId());
        $this->assertInstanceOf(ReactionTypePaid::class, $paid);
        $this->assertSame('paid', $paid->getType());
    }

    public function testUnknownTypeDecodesToTheBaseClass()
    {
        $reaction = ReactionType::fromResponse(['type' => 'some_future_type', 'some_field' => 1]);

        $this->assertSame(ReactionType::class, get_class($reaction));
        $this->assertSame('some_future_type', $reaction->getType());
    }

    public function testReactionCountDecodesItsType()
    {
        $count = ReactionCount::fromResponse(['type' => ['type' => 'emoji', 'emoji' => '👍'], 'total_count' => 3]);

        $this->assertInstanceOf(ReactionTypeEmoji::class, $count->getType());
        $this->assertSame('👍', $count->getType()->getEmoji());
        $this->assertSame(3, $count->getTotalCount());
    }

    public function testReactionCountWithUnknownType()
    {
        $count = ReactionCount::fromResponse(['type' => ['type' => 'some_future_type'], 'total_count' => 1]);

        $this->assertSame(ReactionType::class, get_class($count->getType()));
        $this->assertSame('some_future_type', $count->getType()->getType());
        $this->assertSame(1, $count->getTotalCount());
    }

    public function testArrayOfReactionTypeKeepsPaidAndUnknownTypes()
    {
        $reactions = ArrayOfReactionType::fromResponse([
            ['type' => 'emoji', 'emoji' => '👍'],
            ['type' => 'paid'],
            ['type' => 'some_future_type'],
        ]);

        $this->assertCount(3, $reactions);
        $this->assertInstanceOf(ReactionTypeEmoji::class, $reactions[0]);
        $this->assertInstanceOf(ReactionTypePaid::class, $reactions[1]);
        $this->assertSame(ReactionType::class, get_class($reactions[2]));
        $this->assertSame('some_future_type', $reactions[2]->getType());
    }

    public function testPaidReactionSerializesItsType()
    {
        $this->assertSame('{"type":"paid"}', (new ReactionTypePaid())->toJson());
    }
}
