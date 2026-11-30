<?php

namespace TelegramBot\Api\Test;

use PHPUnit\Framework\TestCase;
use TelegramBot\Api\BotApi;
use TelegramBot\Api\Http\HttpClientInterface;
use TelegramBot\Api\Types\BotFullInfo;
use TelegramBot\Api\Types\User;

/**
 * @see https://core.telegram.org/bots/api#setmysettings
 */
class BotSettingsTest extends TestCase
{
    /**
     * @var array|null
     */
    private $requestData;

    /**
     * @var string|null
     */
    private $requestUrl;

    public function testSetMySettingsSendsOnlySpecifiedSettings()
    {
        $botApi = $this->createBotApi(true);

        $result = $botApi->setMySettings(canJoinGroups: false, callbackQueryMode: 'auto');

        $this->assertTrue($result);
        $this->assertEndpoint('setMySettings');
        $this->assertSame([
            'can_join_groups' => 'false',
            'callback_query_mode' => 'auto',
        ], $this->requestData);
    }

    public function testSetMySettingsSendsEverySetting()
    {
        $botApi = $this->createBotApi(true);

        $botApi->setMySettings(
            true,
            'Search…',
            false,
            100,
            true,
            false,
            true,
            false,
            true,
            false,
            true,
            false,
            true,
            false,
            'inline'
        );

        $this->assertSame([
            'supports_inline_queries' => 'true',
            'inline_query_placeholder' => 'Search…',
            'needs_inline_query_location' => 'false',
            'inline_feedback_share_denominator' => 100,
            'can_join_groups' => 'true',
            'can_read_all_group_messages' => 'false',
            'can_connect_to_business' => 'true',
            'can_manage_bots' => 'false',
            'supports_guest_queries' => 'true',
            'supports_join_request_queries' => 'false',
            'has_topics_enabled' => 'true',
            'allows_users_to_create_topics' => 'false',
            'has_topic_sidebar' => 'true',
            'can_communicate_with_bots' => 'false',
            'callback_query_mode' => 'inline',
        ], $this->requestData);
    }

    /**
     * An empty placeholder restores the default one and a zero denominator stops chosen inline results,
     * so neither may be mistaken for an unset setting.
     */
    public function testSetMySettingsKeepsEmptyPlaceholderAndZeroDenominator()
    {
        $botApi = $this->createBotApi(true);

        $botApi->setMySettings(inlineQueryPlaceholder: '', inlineFeedbackShareDenominator: 0);

        $this->assertSame([
            'inline_query_placeholder' => '',
            'inline_feedback_share_denominator' => 0,
        ], $this->requestData);
    }

    public function testGetMeReturnsBotFullInfo()
    {
        $botApi = $this->createBotApi([
            'id' => 123456,
            'is_bot' => true,
            'first_name' => 'Test Bot',
            'username' => 'test_bot',
            'can_join_groups' => false,
            'supports_inline_queries' => true,
            'inline_query_placeholder' => 'Search…',
            'has_topic_sidebar' => true,
        ]);

        $me = $botApi->getMe();

        $this->assertEndpoint('getMe');
        $this->assertInstanceOf(BotFullInfo::class, $me);
        $this->assertInstanceOf(User::class, $me);
        $this->assertSame('test_bot', $me->getUsername());
        $this->assertFalse($me->getCanJoinGroups());
        $this->assertTrue($me->getSupportsInlineQueries());
        $this->assertSame('Search…', $me->getInlineQueryPlaceholder());
        $this->assertTrue($me->getHasTopicSidebar());
    }

    private function createBotApi($response)
    {
        $httpClient = $this->createMock(HttpClientInterface::class);

        $httpClient
            ->expects($this->once())
            ->method('request')
            ->willReturnCallback(function ($url, ?array $data = null) use ($response) {
                $this->requestUrl = $url;
                $this->requestData = $data;

                return $response;
            })
        ;

        return new BotApi('token', $httpClient);
    }

    private function assertEndpoint($method)
    {
        $this->assertIsString($this->requestUrl);
        $this->assertStringEndsWith('/' . $method, $this->requestUrl);
    }
}
