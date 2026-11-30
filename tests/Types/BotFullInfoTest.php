<?php

namespace TelegramBot\Api\Test\Types;

use TelegramBot\Api\Test\AbstractTypeTest;
use TelegramBot\Api\Types\BotFullInfo;
use TelegramBot\Api\Types\User;

class BotFullInfoTest extends AbstractTypeTest
{
    protected static function getType()
    {
        return BotFullInfo::class;
    }

    public static function getMinResponse()
    {
        return [
            'id' => 123456,
            'first_name' => 'Test Bot',
        ];
    }

    public static function getFullResponse()
    {
        return [
            'id' => 123456,
            'is_bot' => true,
            'first_name' => 'Test Bot',
            'username' => 'test_bot',
            'active_usernames' => ['test_bot', 'test_bot_alias'],
            'can_join_groups' => true,
            'can_read_all_group_messages' => false,
            'supports_guest_queries' => true,
            'supports_inline_queries' => true,
            'inline_query_placeholder' => 'Search…',
            'needs_inline_query_location' => false,
            'can_connect_to_business' => true,
            'has_main_web_app' => false,
            'has_topics_enabled' => true,
            'allows_users_to_create_topics' => false,
            'has_topic_sidebar' => true,
            'can_manage_bots' => false,
            'supports_join_request_queries' => true,
        ];
    }

    /**
     * @param BotFullInfo $item
     * @return void
     */
    protected function assertMinItem($item)
    {
        $this->assertSame(123456, $item->getId());
        $this->assertSame('Test Bot', $item->getFirstName());
        $this->assertNull($item->getUsername());
        $this->assertNull($item->getActiveUsernames());
        $this->assertNull($item->getCanJoinGroups());
        $this->assertNull($item->getCanReadAllGroupMessages());
        $this->assertNull($item->getSupportsGuestQueries());
        $this->assertNull($item->getSupportsInlineQueries());
        $this->assertNull($item->getInlineQueryPlaceholder());
        $this->assertNull($item->getNeedsInlineQueryLocation());
        $this->assertNull($item->getCanConnectToBusiness());
        $this->assertNull($item->getHasMainWebApp());
        $this->assertNull($item->getHasTopicsEnabled());
        $this->assertNull($item->getAllowsUsersToCreateTopics());
        $this->assertNull($item->getHasTopicSidebar());
        $this->assertNull($item->getCanManageBots());
        $this->assertNull($item->getSupportsJoinRequestQueries());
    }

    /**
     * @param BotFullInfo $item
     * @return void
     */
    protected function assertFullItem($item)
    {
        $this->assertSame(123456, $item->getId());
        $this->assertTrue($item->isBot());
        $this->assertSame('Test Bot', $item->getFirstName());
        $this->assertSame('test_bot', $item->getUsername());
        $this->assertSame(['test_bot', 'test_bot_alias'], $item->getActiveUsernames());
        $this->assertTrue($item->getCanJoinGroups());
        $this->assertFalse($item->getCanReadAllGroupMessages());
        $this->assertTrue($item->getSupportsGuestQueries());
        $this->assertTrue($item->getSupportsInlineQueries());
        $this->assertSame('Search…', $item->getInlineQueryPlaceholder());
        $this->assertFalse($item->getNeedsInlineQueryLocation());
        $this->assertTrue($item->getCanConnectToBusiness());
        $this->assertFalse($item->getHasMainWebApp());
        $this->assertTrue($item->getHasTopicsEnabled());
        $this->assertFalse($item->getAllowsUsersToCreateTopics());
        $this->assertTrue($item->getHasTopicSidebar());
        $this->assertFalse($item->getCanManageBots());
        $this->assertTrue($item->getSupportsJoinRequestQueries());
    }

    public function testIsAUser()
    {
        $this->assertInstanceOf(User::class, static::createFullInstance());
    }

    public function testToJsonKeepsFalseSettings()
    {
        $json = json_decode(static::createFullInstance()->toJson(), true);

        $this->assertSame(static::getFullResponse(), $json);
    }
}
