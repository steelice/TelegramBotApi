<?php

namespace TelegramBot\Api\Test;

use PHPUnit\Framework\TestCase;
use TelegramBot\Api\BotApi;
use TelegramBot\Api\Http\HttpClientInterface;
use TelegramBot\Api\Types\Rich\InputRichBlockParagraph;
use TelegramBot\Api\Types\Rich\InputRichMessage;

/**
 * Parameters the caller didn't pass (null) must not be sent: the curl client would send them as empty strings,
 * and Telegram rejects some of them, e.g. an empty rich_message in editMessageText. Every other value is sent.
 *
 * The requests are captured at the HttpClientInterface level, i.e. exactly what goes to the network.
 */
class RequestParametersTest extends TestCase
{
    private const CHAT_ID = -1001234567890;

    /**
     * @var array|null
     */
    private $requestData;

    public function testCallDropsOnlyNullParameters()
    {
        $botApi = $this->createBotApi(true);
        $file = new \CURLStringFile('bytes', 'file.txt');

        $botApi->call('someMethod', [
            'null' => null,
            'empty_string' => '',
            'false' => false,
            'zero' => 0,
            'zero_string' => '0',
            'file' => $file,
        ]);

        $this->assertSame([
            'empty_string' => '',
            'false' => false,
            'zero' => 0,
            'zero_string' => '0',
            'file' => $file,
        ], $this->requestData);
    }

    public function testCallWithoutParametersSendsNoData()
    {
        $botApi = $this->createBotApi(true);

        $botApi->call('someMethod');

        $this->assertNull($this->requestData);
    }

    public function testEditMessageTextSendsOnlyPassedParameters()
    {
        $botApi = $this->createBotApi($this->messageResponse());

        $botApi->editMessageText(self::CHAT_ID, 42, 'new text');

        $this->assertSame(self::CHAT_ID, $this->requestData['chat_id']);
        $this->assertSame(42, $this->requestData['message_id']);
        $this->assertSame('new text', $this->requestData['text']);
        foreach ([
            'rich_message',
            'business_connection_id',
            'inline_message_id',
            'link_preview_options',
            'reply_markup',
            'parse_mode',
        ] as $parameter) {
            $this->assertArrayNotHasKey($parameter, $this->requestData);
        }
    }

    public function testEditMessageTextWithRichMessageOnly()
    {
        $botApi = $this->createBotApi($this->messageResponse());

        $botApi->editMessageText(
            self::CHAT_ID,
            42,
            null,
            richMessage: InputRichMessage::fromBlocks([new InputRichBlockParagraph('edited')])
        );

        $this->assertSame('{"blocks":[{"type":"paragraph","text":"edited"}]}', $this->requestData['rich_message']);
        $this->assertArrayNotHasKey('text', $this->requestData);
    }

    public function testEditMessageTextKeepsEmptyStringAndFalse()
    {
        $botApi = $this->createBotApi($this->messageResponse());

        $botApi->editMessageText(self::CHAT_ID, 42, 'new text', '');

        $this->assertSame('', $this->requestData['parse_mode']);
        $this->assertFalse($this->requestData['disable_web_page_preview']);
    }

    private function createBotApi($response)
    {
        $httpClient = $this->createMock(HttpClientInterface::class);

        $httpClient
            ->expects($this->once())
            ->method('request')
            ->willReturnCallback(function ($url, ?array $data = null) use ($response) {
                $this->requestData = $data;

                return $response;
            })
        ;

        return new BotApi('token', $httpClient);
    }

    private function messageResponse()
    {
        return [
            'message_id' => 42,
            'date' => 1682343644,
            'chat' => [
                'id' => self::CHAT_ID,
                'type' => 'supergroup',
            ],
        ];
    }
}
