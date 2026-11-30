<?php

namespace TelegramBot\Api\Test;

use PHPUnit\Framework\TestCase;
use TelegramBot\Api\BotApi;
use TelegramBot\Api\Http\HttpClientInterface;
use TelegramBot\Api\Types\EphemeralMessageParameters;
use TelegramBot\Api\Types\Inline\InlineKeyboardMarkup;
use TelegramBot\Api\Types\InputMedia\InputMediaPhoto;
use TelegramBot\Api\Types\Message;
use TelegramBot\Api\Types\MessageEntity;
use TelegramBot\Api\Types\ReplyParameters;

/**
 * @see https://core.telegram.org/bots/api#ephemeral-messages-and-commands
 */
class EphemeralMessagesTest extends TestCase
{
    private const CHAT_ID = -1001234567890;
    private const RECEIVER_USER_ID = 777;
    private const EPHEMERAL_MESSAGE_ID = 55;

    /**
     * @var array|null
     */
    private $requestData;

    /**
     * @var string|null
     */
    private $requestUrl;

    public function testSendMessagePassesEphemeralParameters()
    {
        $botApi = $this->createBotApi($this->messageResponse());

        $botApi->sendMessage(
            self::CHAT_ID,
            'only you can see this',
            null,
            false,
            null,
            null,
            false,
            null,
            null,
            null,
            null,
            null,
            self::RECEIVER_USER_ID,
            'callback-query-id'
        );

        $this->assertEndpoint('sendMessage');
        $this->assertSame(
            '{"receiver_user_id":777,"callback_query_id":"callback-query-id"}',
            $this->requestData['ephemeral_message_parameters']
        );
    }

    public function testSendMessageOmitsEphemeralParametersWhenNotSet()
    {
        $botApi = $this->createBotApi($this->messageResponse());

        $botApi->sendMessage(self::CHAT_ID, 'a regular message');

        $this->assertEndpoint('sendMessage');
        $this->assertArrayNotHasKey('ephemeral_message_parameters', $this->requestData);
    }

    /**
     * Every sending method listed in the Bot API accepts the ephemeral parameters as its two last arguments.
     *
     * @dataProvider sendMethodProvider
     *
     * @param string $method
     * @param array $arguments Arguments up to (but excluding) $receiverUserId and $callbackQueryId
     */
    public function testSendMethodsPassEphemeralParameters($method, array $arguments)
    {
        $botApi = $this->createBotApi($this->messageResponse());

        $arguments[] = self::RECEIVER_USER_ID;
        $arguments[] = 'callback-query-id';

        $botApi->$method(...$arguments);

        $this->assertEndpoint($method);
        $this->assertSame(
            '{"receiver_user_id":777,"callback_query_id":"callback-query-id"}',
            $this->requestData['ephemeral_message_parameters']
        );
    }

    public function sendMethodProvider()
    {
        return [
            'sendMessage' => ['sendMessage', [self::CHAT_ID, 'text', null, false, null, null, false, null, null, null, null, null]],
            'sendContact' => ['sendContact', [self::CHAT_ID, '+70000000000', 'Alice', null, null, null, false, null, null, null, null]],
            'sendLocation' => ['sendLocation', [self::CHAT_ID, 1.0, 2.0, null, null, false, null, null, null, null, null]],
            'sendVenue' => ['sendVenue', [self::CHAT_ID, 1.0, 2.0, 'title', 'address', null, null, null, false, null, null, null, null]],
            'sendSticker' => ['sendSticker', [self::CHAT_ID, 'file_id', null, null, false, false, null, null, null]],
            'sendVideo' => ['sendVideo', [self::CHAT_ID, 'file_id', null, null, null, null, false, false, null, null, null, null, null, null, false]],
            'sendAnimation' => ['sendAnimation', [self::CHAT_ID, 'file_id', null, null, null, null, false, null, null, null, null, null, null, false]],
            'sendVoice' => ['sendVoice', [self::CHAT_ID, 'file_id', null, null, null, null, false, null, null, null, null, null]],
            'sendAudio' => ['sendAudio', [self::CHAT_ID, 'file_id', null, null, null, null, null, false, null, null, null, null, null]],
            'sendPhoto' => ['sendPhoto', [self::CHAT_ID, 'file_id', null, null, null, false, null, null, null, null, null, null, null]],
            'sendDocument' => ['sendDocument', [self::CHAT_ID, 'file_id', null, null, null, false, null, null, null, null, null, null]],
            'sendVideoNote' => ['sendVideoNote', [self::CHAT_ID, 'file_id', null, null, null, null, false, null, null, null, null, null]],
        ];
    }

    public function testReplyToEphemeralMessage()
    {
        $botApi = $this->createBotApi($this->messageResponse());

        $replyParameters = new ReplyParameters();
        $replyParameters->setEphemeralMessageId(self::EPHEMERAL_MESSAGE_ID);

        $botApi->sendMessage(
            self::CHAT_ID,
            'a reply',
            null,
            false,
            null,
            null,
            false,
            null,
            null,
            null,
            $replyParameters,
            null,
            self::RECEIVER_USER_ID
        );

        $this->assertSame('{"ephemeral_message_id":55}', $this->requestData['reply_parameters']);
        $this->assertSame('{"receiver_user_id":777}', $this->requestData['ephemeral_message_parameters']);
    }

    public function testSendMessageAcceptsEphemeralMessageParametersObject()
    {
        $botApi = $this->createBotApi($this->messageResponse());

        $botApi->sendMessage(
            self::CHAT_ID,
            'in place of the original message',
            null,
            false,
            null,
            null,
            false,
            null,
            null,
            null,
            null,
            null,
            new EphemeralMessageParameters(self::RECEIVER_USER_ID, 'callback-query-id', true)
        );

        $this->assertSame(
            '{"receiver_user_id":777,"callback_query_id":"callback-query-id","replace_callback_query_message":true}',
            $this->requestData['ephemeral_message_parameters']
        );
    }

    public function testSendMessageReturnsEphemeralMessage()
    {
        $botApi = $this->createBotApi($this->messageResponse());

        $message = $botApi->sendMessage(self::CHAT_ID, 'text', null, false, null, null, false, null, null, null, null, null, self::RECEIVER_USER_ID);

        $this->assertInstanceOf(Message::class, $message);
        $this->assertSame(0, $message->getMessageId());
        $this->assertSame(self::EPHEMERAL_MESSAGE_ID, $message->getEphemeralMessageId());
        $this->assertNotNull($message->getReceiverUser());
        $this->assertSame(self::RECEIVER_USER_ID, $message->getReceiverUser()->getId());
    }

    public function testEditEphemeralMessageText()
    {
        $botApi = $this->createBotApi(true);

        $entity = MessageEntity::fromResponse(['type' => 'bold', 'offset' => 0, 'length' => 3]);

        $result = $botApi->editEphemeralMessageText(
            self::CHAT_ID,
            self::RECEIVER_USER_ID,
            self::EPHEMERAL_MESSAGE_ID,
            'new text',
            'HTML',
            [$entity],
            null,
            $this->createReplyMarkup()
        );

        $this->assertTrue($result);
        $this->assertEndpoint('editEphemeralMessageText');
        $this->assertSame(self::CHAT_ID, $this->requestData['chat_id']);
        $this->assertSame(self::RECEIVER_USER_ID, $this->requestData['receiver_user_id']);
        $this->assertSame(self::EPHEMERAL_MESSAGE_ID, $this->requestData['ephemeral_message_id']);
        $this->assertSame('new text', $this->requestData['text']);
        $this->assertSame('HTML', $this->requestData['parse_mode']);
        $this->assertSame('[{"type":"bold","offset":0,"length":3}]', $this->requestData['entities']);
        $this->assertIsString($this->requestData['reply_markup']);
    }

    public function testEditEphemeralMessageTextWithoutOptionalParameters()
    {
        $botApi = $this->createBotApi(true);

        $botApi->editEphemeralMessageText(self::CHAT_ID, self::RECEIVER_USER_ID, self::EPHEMERAL_MESSAGE_ID, 'new text');

        $this->assertSame('new text', $this->requestData['text']);
        // Unset parameters must not be sent at all: curl would send them as empty strings, and Telegram rejects
        // an empty rich_message
        foreach (['parse_mode', 'entities', 'rich_message', 'link_preview_options', 'reply_markup'] as $parameter) {
            $this->assertArrayNotHasKey($parameter, $this->requestData);
        }
    }

    public function testEditEphemeralMessageMedia()
    {
        $botApi = $this->createBotApi(true);

        $media = InputMediaPhoto::fromResponse(['type' => 'photo', 'media' => 'file_id']);

        $result = $botApi->editEphemeralMessageMedia(
            self::CHAT_ID,
            self::RECEIVER_USER_ID,
            self::EPHEMERAL_MESSAGE_ID,
            $media
        );

        $this->assertTrue($result);
        $this->assertEndpoint('editEphemeralMessageMedia');
        $this->assertSame(self::RECEIVER_USER_ID, $this->requestData['receiver_user_id']);
        $this->assertSame(self::EPHEMERAL_MESSAGE_ID, $this->requestData['ephemeral_message_id']);
        $this->assertSame('{"type":"photo","media":"file_id"}', $this->requestData['media']);
    }

    public function testEditEphemeralMessageCaption()
    {
        $botApi = $this->createBotApi(true);

        $entity = MessageEntity::fromResponse(['type' => 'bold', 'offset' => 0, 'length' => 3]);

        $result = $botApi->editEphemeralMessageCaption(
            self::CHAT_ID,
            self::RECEIVER_USER_ID,
            self::EPHEMERAL_MESSAGE_ID,
            'new caption',
            'MarkdownV2',
            [$entity]
        );

        $this->assertTrue($result);
        $this->assertEndpoint('editEphemeralMessageCaption');
        $this->assertSame('new caption', $this->requestData['caption']);
        $this->assertSame('MarkdownV2', $this->requestData['parse_mode']);
        $this->assertSame('[{"type":"bold","offset":0,"length":3}]', $this->requestData['caption_entities']);
    }

    public function testEditEphemeralMessageReplyMarkup()
    {
        $botApi = $this->createBotApi(true);

        $result = $botApi->editEphemeralMessageReplyMarkup(
            self::CHAT_ID,
            self::RECEIVER_USER_ID,
            self::EPHEMERAL_MESSAGE_ID,
            $this->createReplyMarkup()
        );

        $this->assertTrue($result);
        $this->assertEndpoint('editEphemeralMessageReplyMarkup');
        $this->assertSame(
            ['chat_id', 'receiver_user_id', 'ephemeral_message_id', 'reply_markup'],
            array_keys($this->requestData)
        );
    }

    public function testDeleteEphemeralMessage()
    {
        $botApi = $this->createBotApi(true);

        $result = $botApi->deleteEphemeralMessage(self::CHAT_ID, self::RECEIVER_USER_ID, self::EPHEMERAL_MESSAGE_ID);

        $this->assertTrue($result);
        $this->assertEndpoint('deleteEphemeralMessage');
        $this->assertSame([
            'chat_id' => self::CHAT_ID,
            'receiver_user_id' => self::RECEIVER_USER_ID,
            'ephemeral_message_id' => self::EPHEMERAL_MESSAGE_ID,
        ], $this->requestData);
    }

    /**
     * @param mixed $response
     * @return BotApi
     */
    private function createBotApi($response)
    {
        /** @var HttpClientInterface&\PHPUnit\Framework\MockObject\MockObject $httpClient */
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

    /**
     * @return array
     */
    private function messageResponse()
    {
        return [
            'message_id' => 0,
            'date' => 1682343644,
            'chat' => [
                'id' => self::CHAT_ID,
                'type' => 'supergroup',
            ],
            'ephemeral_message_id' => self::EPHEMERAL_MESSAGE_ID,
            'receiver_user' => [
                'id' => self::RECEIVER_USER_ID,
                'first_name' => 'Alice',
                'is_bot' => false,
            ],
        ];
    }

    /**
     * @return InlineKeyboardMarkup
     */
    private function createReplyMarkup()
    {
        return new InlineKeyboardMarkup([
            [
                ['text' => 'ok', 'callback_data' => 'ok'],
            ],
        ]);
    }

    /**
     * @param string $method
     * @return void
     */
    private function assertEndpoint($method)
    {
        $this->assertIsString($this->requestUrl);
        $this->assertStringEndsWith('/' . $method, $this->requestUrl);
    }
}
