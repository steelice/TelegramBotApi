<?php

namespace TelegramBot\Api\Test;

use PHPUnit\Framework\TestCase;
use TelegramBot\Api\BotApi;
use TelegramBot\Api\Http\HttpClientInterface;
use TelegramBot\Api\Types\InputProfilePhotoAnimated;
use TelegramBot\Api\Types\InputProfilePhotoStatic;

/**
 * @see https://core.telegram.org/bots/api#setmyprofilephoto
 */
class BotProfilePhotoTest extends TestCase
{
    /**
     * @var array|null
     */
    private $requestData;

    /**
     * @var string|null
     */
    private $requestUrl;

    public function testSetMyProfilePhotoUploadsStaticPhoto()
    {
        $botApi = $this->createBotApi(true);
        $file = new \CURLStringFile('jpeg-bytes', 'avatar.jpg', 'image/jpeg');

        $result = $botApi->setMyProfilePhoto(
            new InputProfilePhotoStatic('attach://avatar'),
            ['avatar' => $file]
        );

        $this->assertTrue($result);
        $this->assertEndpoint('setMyProfilePhoto');
        $this->assertSame('{"type":"static","photo":"attach:\/\/avatar"}', $this->requestData['photo']);
        $this->assertSame($file, $this->requestData['avatar']);
    }

    public function testSetMyProfilePhotoUploadsAnimatedPhoto()
    {
        $botApi = $this->createBotApi(true);
        $file = new \CURLStringFile('mp4-bytes', 'avatar.mp4', 'video/mp4');

        $botApi->setMyProfilePhoto(
            new InputProfilePhotoAnimated('attach://avatar', 1.5),
            ['avatar' => $file]
        );

        $this->assertEndpoint('setMyProfilePhoto');
        $this->assertSame(
            '{"type":"animated","animation":"attach:\/\/avatar","main_frame_timestamp":1.5}',
            $this->requestData['photo']
        );
        $this->assertSame($file, $this->requestData['avatar']);
    }

    public function testAnimatedPhotoOmitsMainFrameTimestampWhenNotSet()
    {
        $photo = new InputProfilePhotoAnimated('attach://avatar');

        $this->assertSame('{"type":"animated","animation":"attach:\/\/avatar"}', $photo->toJson());
    }

    public function testProfilePhotoTypesAreBuiltFromArrays()
    {
        $static = InputProfilePhotoStatic::fromResponse(['type' => 'static', 'photo' => 'attach://a']);
        $animated = InputProfilePhotoAnimated::fromResponse([
            'type' => 'animated',
            'animation' => 'attach://b',
            'main_frame_timestamp' => 2.0,
        ]);

        $this->assertSame('static', $static->getType());
        $this->assertSame('attach://a', $static->getPhoto());
        $this->assertSame('animated', $animated->getType());
        $this->assertSame('attach://b', $animated->getAnimation());
        $this->assertSame(2.0, $animated->getMainFrameTimestamp());
    }

    public function testRemoveMyProfilePhoto()
    {
        $botApi = $this->createBotApi(true);

        $this->assertTrue($botApi->removeMyProfilePhoto());
        $this->assertEndpoint('removeMyProfilePhoto');
        $this->assertNull($this->requestData);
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
