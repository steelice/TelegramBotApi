# PHP Telegram Bot Api

An extended native php wrapper for [Telegram Bot API](https://core.telegram.org/bots/api) without requirements. Supports all methods and types of responses.

## Bots: An introduction for developers
>Bots are special Telegram accounts designed to handle messages automatically. Users can interact with bots by sending them command messages in private or group chats.

>You control your bots using HTTPS requests to [bot API](https://core.telegram.org/bots/api).

>The Bot API is an HTTP-based interface created for developers keen on building bots for Telegram.
To learn how to create and set up a bot, please consult [Introduction to Bots](https://core.telegram.org/bots) and [Bot FAQ](https://core.telegram.org/bots/faq).

## Installation

Via Composer

``` bash
$ composer require steelice/TelegramBotApi
```

## Usage

### API Wrapper
#### Send message
``` php
$bot = new \TelegramBot\Api\BotApi('YOUR_BOT_API_TOKEN');

$bot->sendMessage($chatId, $messageText);
```
#### Send document
```php
$bot = new \TelegramBot\Api\BotApi('YOUR_BOT_API_TOKEN');

$document = new \CURLFile('document.txt');

$bot->sendDocument($chatId, $document);
```
#### Send message with reply keyboard
```php
$bot = new \TelegramBot\Api\BotApi('YOUR_BOT_API_TOKEN');

$keyboard = new \TelegramBot\Api\Types\ReplyKeyboardMarkup(array(array("one", "two", "three")), true); // true for one-time keyboard

$bot->sendMessage($chatId, $messageText, null, false, null, $keyboard);
```
#### Send message with inline keyboard
```php
$bot = new \TelegramBot\Api\BotApi('YOUR_BOT_API_TOKEN');

$keyboard = new \TelegramBot\Api\Types\Inline\InlineKeyboardMarkup(
            [
                [
                    ['text' => 'link', 'url' => 'https://core.telegram.org']
                ]
            ]
        );
        
$bot->sendMessage($chatId, $messageText, null, false, null, $keyboard);
```
#### Send a rich message
Rich messages (Bot API 10.1+) are built from blocks, or from HTML / Markdown content:
```php
$bot = new \TelegramBot\Api\BotApi('YOUR_BOT_API_TOKEN');

$richMessage = \TelegramBot\Api\Types\Rich\InputRichMessage::fromBlocks([
    new \TelegramBot\Api\Types\Rich\InputRichBlockSectionHeading('Release notes', 1),
    new \TelegramBot\Api\Types\Rich\InputRichBlockParagraph([
        'Bot API ',
        new \TelegramBot\Api\Types\Rich\RichTextBold('10.3'),
        ' is out — see the ',
        new \TelegramBot\Api\Types\Rich\RichTextUrl('changelog', 'https://core.telegram.org/bots/api-changelog'),
        '.',
    ]),
    new \TelegramBot\Api\Types\Rich\InputRichBlockButtons([
        new \TelegramBot\Api\Types\Rich\RichMessageButton('Read more', 'primary', 'https://core.telegram.org/bots/api'),
    ]),
]);

$bot->sendRichMessage($chatId, $richMessage);
```
```php
$bot->sendRichMessage($chatId, \TelegramBot\Api\Types\Rich\InputRichMessage::fromMarkdown(
    "# Release notes\n\nBot API **10.3** is out."
));
```
A block may carry media. Reference a new file with `attach://<name>` and pass the handle in `$attachments`:
```php
$photo = new \TelegramBot\Api\Types\InputMedia\InputMediaPhoto();
$photo->setMedia('attach://cover');

$richMessage = \TelegramBot\Api\Types\Rich\InputRichMessage::fromBlocks([
    new \TelegramBot\Api\Types\Rich\InputRichBlockPhoto(
        $photo,
        new \TelegramBot\Api\Types\Rich\RichBlockCaption('The cover')
    ),
]);

$bot->sendRichMessage($chatId, $richMessage, attachments: ['cover' => new \CURLFile('cover.jpg')]);
```
While a reply is being generated, stream it with `sendRichMessageDraft()` and send the final message with
`sendRichMessage()` once it is complete:
```php
// $canStop = true adds a "stop" button to the draft
$bot->sendRichMessageDraft($chatId, $draftId, $partialRichMessage, null, true);
```
`\TelegramBot\Api\Client` reports a press of that button:
```php
$client = new \TelegramBot\Api\Client('YOUR_BOT_API_TOKEN');

$client->stoppedMessageGeneration(function (\TelegramBot\Api\Types\MessageGenerationStopped $stopped) {
    // stop generating the message identified by $stopped->getDraftId()
});
```
An incoming rich message is available on `\TelegramBot\Api\Types\Message::getRichMessage()`.

#### Send media group
```php
$bot = new \TelegramBot\Api\BotApi('YOUR_BOT_API_TOKEN');

$media = new \TelegramBot\Api\Types\InputMedia\ArrayOfInputMedia();
$media->addItem(new TelegramBot\Api\Types\InputMedia\InputMediaPhoto('https://avatars3.githubusercontent.com/u/9335727'));
$media->addItem(new TelegramBot\Api\Types\InputMedia\InputMediaPhoto('https://avatars3.githubusercontent.com/u/9335727'));
// Same for video
// $media->addItem(new TelegramBot\Api\Types\InputMedia\InputMediaVideo('http://clips.vorwaerts-gmbh.de/VfE_html5.mp4'));
$bot->sendMediaGroup($chatId, $media);
```

#### Set the bot's profile photo
Profile photos can only be uploaded as a new file. Reference it with `attach://<name>` and pass the handle in `$attachments`:
```php
$bot = new \TelegramBot\Api\BotApi('YOUR_BOT_API_TOKEN');

$bot->setMyProfilePhoto(
    new \TelegramBot\Api\Types\InputProfilePhotoStatic('attach://avatar'),
    ['avatar' => new \CURLFile('avatar.jpg')]
);

// An animated MPEG4 photo; the frame at 1.5 s is used as the static fallback
$bot->setMyProfilePhoto(
    new \TelegramBot\Api\Types\InputProfilePhotoAnimated('attach://avatar', 1.5),
    ['avatar' => new \CURLFile('avatar.mp4')]
);

$bot->removeMyProfilePhoto();
```

#### Change the bot's settings
Settings that aren't passed remain unchanged, so call it with named arguments:
```php
$bot = new \TelegramBot\Api\BotApi('YOUR_BOT_API_TOKEN');

$bot->setMySettings(
    supportsInlineQueries: true,
    inlineQueryPlaceholder: 'Search…',
    canJoinGroups: false,
    callbackQueryMode: 'auto'
);

$me = $bot->getMe(); // \TelegramBot\Api\Types\BotFullInfo
$me->getSupportsInlineQueries(); // true
$me->getInlineQueryPlaceholder(); // 'Search…'
```

#### Client

```php
require_once "vendor/autoload.php";

try {
    $bot = new \TelegramBot\Api\Client('YOUR_BOT_API_TOKEN');
    // or initialize with botan.io tracker api key
    // $bot = new \TelegramBot\Api\Client('YOUR_BOT_API_TOKEN', 'YOUR_BOTAN_TRACKER_API_KEY');
    

    //Handle /ping command
    $bot->command('ping', function ($message) use ($bot) {
        $bot->sendMessage($message->getChat()->getId(), 'pong!');
    });
    
    //Handle text messages
    $bot->on(function (\TelegramBot\Api\Types\Update $update) use ($bot) {
        $message = $update->getMessage();
        $id = $message->getChat()->getId();
        $bot->sendMessage($id, 'Your message: ' . $message->getText());
    }, function () {
        return true;
    });
    
    $bot->run();

} catch (\TelegramBot\Api\Exception $e) {
    $e->getMessage();
}
```

## Testing

``` bash
$ composer test
```

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
