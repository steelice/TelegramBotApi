<?php

namespace TelegramBot\Api\Test;

use PHPUnit\Framework\TestCase;
use TelegramBot\Api\BotApi;
use TelegramBot\Api\Http\HttpClientInterface;
use TelegramBot\Api\InvalidArgumentException;
use TelegramBot\Api\Types\EphemeralMessageParameters;
use TelegramBot\Api\Types\Inline\InlineKeyboardMarkup;
use TelegramBot\Api\Types\InputMedia\InputMediaPhoto;
use TelegramBot\Api\Types\Message;
use TelegramBot\Api\Types\Rich\InputRichBlockButtons;
use TelegramBot\Api\Types\Rich\InputRichBlockDivider;
use TelegramBot\Api\Types\Rich\InputRichBlockList;
use TelegramBot\Api\Types\Rich\InputRichBlockListItem;
use TelegramBot\Api\Types\Rich\InputRichBlockParagraph;
use TelegramBot\Api\Types\Rich\InputRichBlockPhoto;
use TelegramBot\Api\Types\Rich\InputRichBlockSectionHeading;
use TelegramBot\Api\Types\Rich\InputRichBlockTable;
use TelegramBot\Api\Types\Rich\InputRichBlockThinking;
use TelegramBot\Api\Types\Rich\InputRichMessage;
use TelegramBot\Api\Types\Rich\InputRichMessageMedia;
use TelegramBot\Api\Types\Rich\RichBlockCaption;
use TelegramBot\Api\Types\Rich\RichBlockTableCell;
use TelegramBot\Api\Types\Rich\RichMessageButton;
use TelegramBot\Api\Types\Rich\RichTextBold;
use TelegramBot\Api\Types\Rich\RichTextUrl;

class RichMessagesTest extends TestCase
{
    private const CHAT_ID = -1001234567890;

    private $requestData;

    private $requestUrl;

    public function testSendRichMessageWithBlocks()
    {
        $botApi = $this->createBotApi($this->messageResponse());

        $message = $botApi->sendRichMessage(self::CHAT_ID, InputRichMessage::fromBlocks([
            new InputRichBlockSectionHeading('Release notes', 1),
            new InputRichBlockParagraph([
                'Bot API ',
                new RichTextBold('10.3'),
                ' — see the ',
                new RichTextUrl('changelog', 'https://core.telegram.org/bots/api-changelog'),
            ]),
            new InputRichBlockDivider(),
        ]));

        $this->assertInstanceOf(Message::class, $message);
        $this->assertEndpoint('sendRichMessage');
        $this->assertSame(self::CHAT_ID, $this->requestData['chat_id']);
        $this->assertSame(
            '{"blocks":['
            . '{"type":"heading","text":"Release notes","size":1},'
            . '{"type":"paragraph","text":["Bot API ",{"type":"bold","text":"10.3"},'
            . '" \\u2014 see the ",{"type":"url","text":"changelog","url":"https:\/\/core.telegram.org\/bots\/api-changelog"}]},'
            . '{"type":"divider"}'
            . ']}',
            $this->requestData['rich_message']
        );
    }

    public function testSendRichMessageWithMarkdownAndMedia()
    {
        $botApi = $this->createBotApi($this->messageResponse());

        $photo = new InputMediaPhoto();
        $photo->setMedia('https://example.com/a.jpg');

        $botApi->sendRichMessage(self::CHAT_ID, InputRichMessage::fromMarkdown(
            "# Title\n\n![pic](tg://photo?id=pic-1)",
            [new InputRichMessageMedia('pic-1', $photo)]
        ));

        $this->assertSame(
            '{"markdown":"# Title\n\n![pic](tg:\/\/photo?id=pic-1)",'
            . '"media":[{"id":"pic-1","media":{"type":"photo","media":"https:\/\/example.com\/a.jpg"}}]}',
            $this->requestData['rich_message']
        );
    }

    public function testSendRichMessageWithHtml()
    {
        $botApi = $this->createBotApi($this->messageResponse());

        $botApi->sendRichMessage(self::CHAT_ID, InputRichMessage::fromHtml('<p>hi</p>', null, true));

        $this->assertSame('{"html":"<p>hi<\/p>","is_rtl":true}', $this->requestData['rich_message']);
    }

    public function testSendRichMessagePassesEveryOptionalParameter()
    {
        $botApi = $this->createBotApi($this->messageResponse());

        $photo = new InputMediaPhoto();
        $photo->setMedia('attach://pic');

        $botApi->sendRichMessage(
            self::CHAT_ID,
            InputRichMessage::fromBlocks([
                new InputRichBlockPhoto($photo, new RichBlockCaption('A picture')),
                new InputRichBlockList([
                    new InputRichBlockListItem([new InputRichBlockParagraph('done')], true, true),
                ]),
                new InputRichBlockTable([
                    [new RichBlockTableCell('A', true), new RichBlockTableCell('B', true)],
                ], true, null, true),
                new InputRichBlockButtons([
                    new RichMessageButton('Open', 'primary', 'https://core.telegram.org'),
                ], 'center'),
            ]),
            new InlineKeyboardMarkup([[['text' => 'ok', 'callback_data' => 'ok']]]),
            true,
            true,
            null,
            11,
            22,
            new EphemeralMessageParameters(777, 'cbq', true),
            null,
            'business-1',
            'effect-1',
            true,
            ['pic' => 'file-handle']
        );

        $this->assertSame('business-1', $this->requestData['business_connection_id']);
        $this->assertSame(11, $this->requestData['message_thread_id']);
        $this->assertSame(22, $this->requestData['direct_messages_topic_id']);
        $this->assertTrue($this->requestData['disable_notification']);
        $this->assertTrue($this->requestData['protect_content']);
        $this->assertTrue($this->requestData['allow_paid_broadcast']);
        $this->assertSame('effect-1', $this->requestData['message_effect_id']);
        $this->assertSame('file-handle', $this->requestData['pic']);
        $this->assertSame(
            '{"receiver_user_id":777,"callback_query_id":"cbq","replace_callback_query_message":true}',
            $this->requestData['ephemeral_message_parameters']
        );
        $this->assertSame(
            '{"blocks":['
            . '{"type":"photo","photo":{"type":"photo","media":"attach:\/\/pic"},"caption":{"text":"A picture"}},'
            . '{"type":"list","items":[{"blocks":[{"type":"paragraph","text":"done"}],"has_checkbox":true,"is_checked":true}]},'
            . '{"type":"table","cells":[[{"text":"A","is_header":true},{"text":"B","is_header":true}]],'
            . '"is_bordered":true,"is_compact":true},'
            . '{"type":"buttons","buttons":[{"text":"Open","style":"primary","url":"https:\/\/core.telegram.org"}],"align":"center"}'
            . ']}',
            $this->requestData['rich_message']
        );
    }

    public function testSendRichMessageRejectsAmbiguousContent()
    {
        $botApi = new BotApi('token', $this->createMock(HttpClientInterface::class));

        $richMessage = new InputRichMessage();
        $richMessage->setHtml('<p>hi</p>');
        $richMessage->setMarkdown('hi');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('requires exactly one of the blocks, html or markdown fields, html and markdown given');

        $botApi->sendRichMessage(self::CHAT_ID, $richMessage);
    }

    public function testSendRichMessageRejectsEmptyContent()
    {
        $botApi = new BotApi('token', $this->createMock(HttpClientInterface::class));

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('requires exactly one of the blocks, html or markdown fields, none given');

        $botApi->sendRichMessage(self::CHAT_ID, new InputRichMessage());
    }

    public function testSendRichMessageDraft()
    {
        $botApi = $this->createBotApi(true);

        $result = $botApi->sendRichMessageDraft(
            777,
            9,
            InputRichMessage::fromBlocks([new InputRichBlockThinking('Reading the docs…')]),
            null,
            true,
            true
        );

        $this->assertTrue($result);
        $this->assertEndpoint('sendRichMessageDraft');
        $this->assertSame(777, $this->requestData['chat_id']);
        $this->assertSame(9, $this->requestData['draft_id']);
        $this->assertTrue($this->requestData['can_stop']);
        $this->assertTrue($this->requestData['keep_on_stop']);
        $this->assertSame(
            '{"blocks":[{"type":"thinking","text":"Reading the docs\\u2026"}]}',
            $this->requestData['rich_message']
        );
    }

    public function testEditMessageTextWithRichMessage()
    {
        $botApi = $this->createBotApi(true);

        $result = $botApi->editMessageText(
            self::CHAT_ID,
            5,
            null,
            null,
            false,
            null,
            null,
            null,
            InputRichMessage::fromBlocks([new InputRichBlockParagraph('edited')])
        );

        $this->assertTrue($result);
        $this->assertEndpoint('editMessageText');
        $this->assertSame(
            '{"blocks":[{"type":"paragraph","text":"edited"}]}',
            $this->requestData['rich_message']
        );
    }

    public function testEditEphemeralMessageTextWithRichMessage()
    {
        $botApi = $this->createBotApi(true);

        $result = $botApi->editEphemeralMessageText(
            self::CHAT_ID,
            777,
            55,
            null,
            null,
            null,
            null,
            null,
            InputRichMessage::fromBlocks([new InputRichBlockParagraph('edited')])
        );

        $this->assertTrue($result);
        $this->assertEndpoint('editEphemeralMessageText');
        $this->assertArrayNotHasKey('text', $this->requestData);
        $this->assertSame(
            '{"blocks":[{"type":"paragraph","text":"edited"}]}',
            $this->requestData['rich_message']
        );
    }

    public function testEditEphemeralMessageCaptionShowsCaptionAboveMedia()
    {
        $botApi = $this->createBotApi(true);

        $botApi->editEphemeralMessageCaption(self::CHAT_ID, 777, 55, 'cap', null, null, null, true);

        $this->assertTrue($this->requestData['show_caption_above_media']);
    }

    public function testEditEphemeralMessageMediaUploadsNewFile()
    {
        $botApi = $this->createBotApi(true);

        $photo = new InputMediaPhoto();
        $photo->setMedia('attach://pic');

        $botApi->editEphemeralMessageMedia(self::CHAT_ID, 777, 55, $photo, null, ['pic' => 'file-handle']);

        $this->assertSame('{"type":"photo","media":"attach:\/\/pic"}', $this->requestData['media']);
        $this->assertSame('file-handle', $this->requestData['pic']);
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

    private function assertEndpoint($method)
    {
        $this->assertIsString($this->requestUrl);
        $this->assertStringEndsWith('/' . $method, $this->requestUrl);
    }
}
