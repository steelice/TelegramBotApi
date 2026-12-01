<?php

namespace TelegramBot\Api\Test;

use GuzzleHttp\Psr7\HttpFactory;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use TelegramBot\Api\BotApi;
use TelegramBot\Api\Http\HttpClientInterface;
use TelegramBot\Api\Http\PsrHttpClient;
use TelegramBot\Api\InvalidArgumentException;
use TelegramBot\Api\Types\File;
use TelegramBot\Api\Types\InputSticker;
use TelegramBot\Api\Types\MaskPosition;
use TelegramBot\Api\Types\Sticker;
use TelegramBot\Api\Types\StickerSet;

/**
 * The requests are captured at the HttpClientInterface level, i.e. exactly what goes to the network.
 *
 * @see https://core.telegram.org/bots/api#stickers
 */
class StickersTest extends TestCase
{
    private const USER_ID = 123456789;

    /**
     * @var array|null
     */
    private $requestData;

    /**
     * @var string|null
     */
    private $requestUrl;

    public function testCreateNewStickerSetSendsStickersAsJsonAndUploadsAttachments()
    {
        $botApi = $this->createBotApi(true);
        $file = new \CURLStringFile('webp-bytes', 'flag.webp', 'image/webp');

        $result = $botApi->createNewStickerSet(
            self::USER_ID,
            'flags_by_test_bot',
            'Flags',
            [
                new InputSticker('attach://flag1', 'static', ['🇺🇦'], null, ['ukraine']),
                new InputSticker('existing_file_id', 'static', ['🏳️', '🏁']),
            ],
            'custom_emoji',
            true,
            ['flag1' => $file]
        );

        $this->assertTrue($result);
        $this->assertEndpoint('createNewStickerSet');
        $this->assertSame(
            ['user_id', 'name', 'title', 'stickers', 'sticker_type', 'needs_repainting', 'flag1'],
            array_keys($this->requestData)
        );
        $this->assertSame(self::USER_ID, $this->requestData['user_id']);
        $this->assertSame('flags_by_test_bot', $this->requestData['name']);
        $this->assertSame('Flags', $this->requestData['title']);
        $this->assertSame('custom_emoji', $this->requestData['sticker_type']);
        $this->assertTrue($this->requestData['needs_repainting']);
        $this->assertSame($file, $this->requestData['flag1']);

        $this->assertIsString($this->requestData['stickers']);
        $this->assertSame([
            ['sticker' => 'attach://flag1', 'format' => 'static', 'emoji_list' => ['🇺🇦'], 'keywords' => ['ukraine']],
            ['sticker' => 'existing_file_id', 'format' => 'static', 'emoji_list' => ['🏳️', '🏁']],
        ], json_decode($this->requestData['stickers'], true));
    }

    public function testCreateNewStickerSetOmitsOptionalParameters()
    {
        $botApi = $this->createBotApi(true);

        $botApi->createNewStickerSet(
            self::USER_ID,
            'animals_by_test_bot',
            'Animals',
            ['first' => new InputSticker('file_id', 'video', ['🐱'])]
        );

        $this->assertSame(['user_id', 'name', 'title', 'stickers'], array_keys($this->requestData));
        // A keyed list must still be sent as a JSON array, not as a JSON object.
        $this->assertStringStartsWith('[{', $this->requestData['stickers']);
        $this->assertSame(
            [['sticker' => 'file_id', 'format' => 'video', 'emoji_list' => ['🐱']]],
            json_decode($this->requestData['stickers'], true)
        );
    }

    public function testCreateNewStickerSetRejectsLegacyStickerDescriptions()
    {
        $botApi = $this->createBotApi(true, 0);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(InputSticker::class);

        $botApi->createNewStickerSet(self::USER_ID, 'name_by_test_bot', 'Title', [['png_sticker' => 'file_id']]);
    }

    public function testCreateNewStickerSetUploadsAttachmentsAsMultipart()
    {
        $path = tempnam(sys_get_temp_dir(), 'sticker');
        file_put_contents($path, 'webp-file-contents');

        try {
            /** @var RequestInterface|null $request */
            $request = null;
            $http = $this->createMock(ClientInterface::class);
            $http
                ->expects($this->once())
                ->method('sendRequest')
                ->willReturnCallback(function (RequestInterface $sentRequest) use (&$request) {
                    $request = $sentRequest;

                    return new Response(200, [], '{"ok":true,"result":true}');
                })
            ;
            $factory = new HttpFactory();
            $botApi = new BotApi('token', new PsrHttpClient($http, $factory, $factory));

            $this->assertTrue($botApi->createNewStickerSet(
                self::USER_ID,
                'flags_by_test_bot',
                'Flags',
                [new InputSticker('attach://flag1', 'static', ['🇺🇦'])],
                'custom_emoji',
                null,
                ['flag1' => new \CURLFile($path, 'image/webp', 'flag.webp')]
            ));
        } finally {
            unlink($path);
        }

        $this->assertInstanceOf(RequestInterface::class, $request);
        $this->assertSame('POST', $request->getMethod());
        $this->assertStringStartsWith('multipart/form-data; boundary=', $request->getHeaderLine('Content-Type'));

        $body = (string) $request->getBody();
        $this->assertStringContainsString('name="sticker_type"', $body);
        $this->assertStringContainsString('custom_emoji', $body);
        $this->assertStringContainsString('name="stickers"', $body);
        $this->assertStringContainsString(
            (string) json_encode([['sticker' => 'attach://flag1', 'format' => 'static', 'emoji_list' => ['🇺🇦']]]),
            $body
        );
        $this->assertStringContainsString('name="user_id"', $body);
        $this->assertStringContainsString((string) self::USER_ID, $body);
        $this->assertStringContainsString('name="flag1"', $body);
        $this->assertStringContainsString('webp-file-contents', $body);
    }

    public function testAddStickerToSetSendsStickerAsJsonAndUploadsAttachment()
    {
        $botApi = $this->createBotApi(true);
        $file = new \CURLStringFile('tgs-bytes', 'flag.tgs');

        $result = $botApi->addStickerToSet(
            self::USER_ID,
            'flags_by_test_bot',
            new InputSticker('attach://flag2', 'animated', ['🇵🇱']),
            ['flag2' => $file]
        );

        $this->assertTrue($result);
        $this->assertEndpoint('addStickerToSet');
        $this->assertSame(['user_id', 'name', 'sticker', 'flag2'], array_keys($this->requestData));
        $this->assertSame(self::USER_ID, $this->requestData['user_id']);
        $this->assertSame('flags_by_test_bot', $this->requestData['name']);
        $this->assertSame($file, $this->requestData['flag2']);
        $this->assertIsString($this->requestData['sticker']);
        $this->assertSame(
            ['sticker' => 'attach://flag2', 'format' => 'animated', 'emoji_list' => ['🇵🇱']],
            json_decode($this->requestData['sticker'], true)
        );
    }

    public function testReplaceStickerInSet()
    {
        $botApi = $this->createBotApi(true);
        $file = new \CURLStringFile('webm-bytes', 'flag.webm');

        $this->assertTrue($botApi->replaceStickerInSet(
            self::USER_ID,
            'flags_by_test_bot',
            'old_file_id',
            new InputSticker('attach://new', 'video', ['🇺🇦']),
            ['new' => $file]
        ));

        $this->assertEndpoint('replaceStickerInSet');
        $this->assertSame(['user_id', 'name', 'old_sticker', 'sticker', 'new'], array_keys($this->requestData));
        $this->assertSame(self::USER_ID, $this->requestData['user_id']);
        $this->assertSame('old_file_id', $this->requestData['old_sticker']);
        $this->assertSame($file, $this->requestData['new']);
        $this->assertSame(
            ['sticker' => 'attach://new', 'format' => 'video', 'emoji_list' => ['🇺🇦']],
            json_decode($this->requestData['sticker'], true)
        );
    }

    public function testUploadStickerFile()
    {
        $botApi = $this->createBotApi([
            'file_id' => 'uploaded_file_id',
            'file_unique_id' => 'uploaded_unique_id',
        ]);
        $file = new \CURLStringFile('png-bytes', 'flag.png', 'image/png');

        $result = $botApi->uploadStickerFile(self::USER_ID, $file, 'static');

        $this->assertInstanceOf(File::class, $result);
        $this->assertSame('uploaded_file_id', $result->getFileId());
        $this->assertEndpoint('uploadStickerFile');
        $this->assertSame([
            'user_id' => self::USER_ID,
            'sticker' => $file,
            'sticker_format' => 'static',
        ], $this->requestData);
    }

    public function testGetCustomEmojiStickersSendsJsonListAndReturnsStickers()
    {
        $botApi = $this->createBotApi([
            $this->customEmojiResponse('5368324170671202286', '🇺🇦'),
            $this->customEmojiResponse('5373141891321699086', '🇵🇱'),
        ]);

        $stickers = $botApi->getCustomEmojiStickers([3 => '5368324170671202286', 7 => '5373141891321699086']);

        $this->assertEndpoint('getCustomEmojiStickers');
        $this->assertSame(
            ['custom_emoji_ids' => '["5368324170671202286","5373141891321699086"]'],
            $this->requestData
        );
        $this->assertCount(2, $stickers);
        $this->assertContainsOnlyInstancesOf(Sticker::class, $stickers);
        $this->assertSame('custom_emoji', $stickers[0]->getType());
        $this->assertSame('5368324170671202286', $stickers[0]->getCustomEmojiId());
        $this->assertSame('🇺🇦', $stickers[0]->getEmoji());
        $this->assertSame('flags_by_test_bot', $stickers[0]->getSetName());
        $this->assertTrue($stickers[0]->getNeedsRepainting());
        $this->assertSame('5373141891321699086', $stickers[1]->getCustomEmojiId());
    }

    public function testGetStickerSetDecodesResponseWithoutLegacyFormatFlags()
    {
        $botApi = $this->createBotApi([
            'name' => 'flags_by_test_bot',
            'title' => 'Flags',
            'sticker_type' => 'custom_emoji',
            'stickers' => [$this->customEmojiResponse('5368324170671202286', '🇺🇦')],
        ]);

        $set = $botApi->getStickerSet('flags_by_test_bot');

        $this->assertInstanceOf(StickerSet::class, $set);
        $this->assertSame(['name' => 'flags_by_test_bot'], $this->requestData);
        $this->assertSame('custom_emoji', $set->getStickerType());
        $this->assertNull($set->getIsAnimated());
        $this->assertNull($set->getIsVideo());
        $this->assertNull($set->getThumbnail());
        $this->assertCount(1, $set->getStickers());
        $this->assertSame('5368324170671202286', $set->getStickers()[0]->getCustomEmojiId());
    }

    public function testSetStickerSetThumbnailSendsFormat()
    {
        $botApi = $this->createBotApi(true);
        $file = new \CURLStringFile('tgs-bytes', 'thumb.tgs');

        $this->assertTrue($botApi->setStickerSetThumbnail('animals_by_test_bot', self::USER_ID, 'animated', $file));

        $this->assertEndpoint('setStickerSetThumbnail');
        $this->assertSame([
            'name' => 'animals_by_test_bot',
            'user_id' => self::USER_ID,
            'thumbnail' => $file,
            'format' => 'animated',
        ], $this->requestData);
    }

    /**
     * @dataProvider simpleMethods
     */
    public function testSimpleStickerMethods($method, array $arguments, array $expectedData, array $jsonParams = [])
    {
        $botApi = $this->createBotApi(true);

        $this->assertTrue($botApi->$method(...$arguments));
        $this->assertEndpoint($method);

        $requestData = $this->requestData;
        foreach ($jsonParams as $param) {
            $this->assertIsString($requestData[$param]);
            $requestData[$param] = json_decode($requestData[$param], true);
        }
        $this->assertSame($expectedData, $requestData);
    }

    public static function simpleMethods()
    {
        $maskPosition = MaskPosition::fromResponse(['point' => 'eyes', 'x_shift' => -0.5, 'y_shift' => 1.5, 'scale' => 2.5]);

        return [
            'deleteStickerFromSet' => ['deleteStickerFromSet', ['file_id'], ['sticker' => 'file_id']],
            'deleteStickerSet' => ['deleteStickerSet', ['flags_by_test_bot'], ['name' => 'flags_by_test_bot']],
            'setStickerSetTitle' => [
                'setStickerSetTitle',
                ['flags_by_test_bot', 'New title'],
                ['name' => 'flags_by_test_bot', 'title' => 'New title'],
            ],
            'setStickerPositionInSet' => [
                'setStickerPositionInSet',
                ['file_id', 0],
                ['sticker' => 'file_id', 'position' => 0],
            ],
            'setStickerEmojiList' => [
                'setStickerEmojiList',
                ['file_id', [1 => '🔥', 5 => '💯']],
                ['sticker' => 'file_id', 'emoji_list' => ['🔥', '💯']],
                ['emoji_list'],
            ],
            'setStickerKeywords' => [
                'setStickerKeywords',
                ['file_id', ['fire', 'hot']],
                ['sticker' => 'file_id', 'keywords' => '["fire","hot"]'],
            ],
            'setStickerKeywords with an empty list' => [
                'setStickerKeywords',
                ['file_id', []],
                ['sticker' => 'file_id', 'keywords' => '[]'],
            ],
            'setStickerKeywords removing keywords' => [
                'setStickerKeywords',
                ['file_id'],
                ['sticker' => 'file_id'],
            ],
            'setStickerMaskPosition' => [
                'setStickerMaskPosition',
                ['file_id', $maskPosition],
                ['sticker' => 'file_id', 'mask_position' => ['point' => 'eyes', 'x_shift' => -0.5, 'y_shift' => 1.5, 'scale' => 2.5]],
                ['mask_position'],
            ],
            'setStickerMaskPosition removing the position' => [
                'setStickerMaskPosition',
                ['file_id', null],
                ['sticker' => 'file_id'],
            ],
            'setCustomEmojiStickerSetThumbnail' => [
                'setCustomEmojiStickerSetThumbnail',
                ['flags_by_test_bot', '5368324170671202286'],
                ['name' => 'flags_by_test_bot', 'custom_emoji_id' => '5368324170671202286'],
            ],
            'setCustomEmojiStickerSetThumbnail dropping the thumbnail' => [
                'setCustomEmojiStickerSetThumbnail',
                ['flags_by_test_bot', ''],
                ['name' => 'flags_by_test_bot', 'custom_emoji_id' => ''],
            ],
            'setStickerSetThumbnail dropping the thumbnail' => [
                'setStickerSetThumbnail',
                ['animals_by_test_bot', self::USER_ID, 'static'],
                ['name' => 'animals_by_test_bot', 'user_id' => self::USER_ID, 'format' => 'static'],
            ],
        ];
    }

    /**
     * @param string $customEmojiId
     * @param string $emoji
     * @return array
     */
    private function customEmojiResponse($customEmojiId, $emoji)
    {
        return [
            'file_id' => 'file_' . $customEmojiId,
            'file_unique_id' => 'unique_' . $customEmojiId,
            'type' => 'custom_emoji',
            'width' => 100,
            'height' => 100,
            'is_animated' => false,
            'is_video' => false,
            'emoji' => $emoji,
            'set_name' => 'flags_by_test_bot',
            'custom_emoji_id' => $customEmojiId,
            'needs_repainting' => true,
        ];
    }

    /**
     * @param mixed $response
     * @param int $expectedRequests
     * @return BotApi
     */
    private function createBotApi($response, $expectedRequests = 1)
    {
        $httpClient = $this->createMock(HttpClientInterface::class);

        $httpClient
            ->expects($this->exactly($expectedRequests))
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
     * @param string $method
     * @return void
     */
    private function assertEndpoint($method)
    {
        $this->assertIsString($this->requestUrl);
        $this->assertStringEndsWith('/' . $method, $this->requestUrl);
    }
}
