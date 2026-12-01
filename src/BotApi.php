<?php

namespace TelegramBot\Api;

use TelegramBot\Api\Http\CurlHttpClient;
use TelegramBot\Api\Types\UserChatBoosts;
use TelegramBot\Api\Types\ReplyParameters;
use TelegramBot\Api\Http\HttpClientInterface;
use TelegramBot\Api\Types\ArrayOfBotCommand;
use TelegramBot\Api\Types\LinkPreviewOptions;
use TelegramBot\Api\Types\ArrayOfReactionType;
use TelegramBot\Api\Types\ArrayOfChatMemberEntity;
use TelegramBot\Api\Types\ArrayOfMessageEntity;
use TelegramBot\Api\Types\ArrayOfMessages;
use TelegramBot\Api\Types\ArrayOfSticker;
use TelegramBot\Api\Types\ArrayOfUpdates;
use TelegramBot\Api\Types\BotCommand;
use TelegramBot\Api\Types\BotFullInfo;
use TelegramBot\Api\Types\ChatFullInfo;
use TelegramBot\Api\Types\ChatInviteLink;
use TelegramBot\Api\Types\ChatMember;
use TelegramBot\Api\Types\EphemeralMessageParameters;
use TelegramBot\Api\Types\File;
use TelegramBot\Api\Types\ForceReply;
use TelegramBot\Api\Types\ForumTopic;
use TelegramBot\Api\Types\Inline\InlineKeyboardMarkup;
use TelegramBot\Api\Types\Inline\QueryResult\AbstractInlineQueryResult;
use TelegramBot\Api\Types\InputMedia\ArrayOfInputMedia;
use TelegramBot\Api\Types\InputMedia\InputMedia;
use TelegramBot\Api\Types\InputProfilePhoto;
use TelegramBot\Api\Types\InputSticker;
use TelegramBot\Api\Types\MaskPosition;
use TelegramBot\Api\Types\Message;
use TelegramBot\Api\Types\MessageEntity;
use TelegramBot\Api\Types\MessageId;
use TelegramBot\Api\Types\Poll;
use TelegramBot\Api\Types\Rich\InputRichMessage;
use TelegramBot\Api\Types\ReplyKeyboardMarkup;
use TelegramBot\Api\Types\ReplyKeyboardRemove;
use TelegramBot\Api\Types\SentWebAppMessage;
use TelegramBot\Api\Types\Sticker;
use TelegramBot\Api\Types\StickerSet;
use TelegramBot\Api\Types\Update;
use TelegramBot\Api\Types\User;
use TelegramBot\Api\Types\UserProfilePhotos;
use TelegramBot\Api\Types\WebhookInfo;

/**
 * Class BotApi
 *
 * @package TelegramBot\Api
 */
class BotApi
{
    /**
     * @deprecated
     *
     * HTTP codes
     *
     * @var array
     */
    public static $codes = [
        // Informational 1xx
        100 => 'Continue',
        101 => 'Switching Protocols',
        102 => 'Processing',            // RFC2518
        // Success 2xx
        200 => 'OK',
        201 => 'Created',
        202 => 'Accepted',
        203 => 'Non-Authoritative Information',
        204 => 'No Content',
        205 => 'Reset Content',
        206 => 'Partial Content',
        207 => 'Multi-Status',          // RFC4918
        208 => 'Already Reported',      // RFC5842
        226 => 'IM Used',               // RFC3229
        // Redirection 3xx
        300 => 'Multiple Choices',
        301 => 'Moved Permanently',
        302 => 'Found', // 1.1
        303 => 'See Other',
        304 => 'Not Modified',
        305 => 'Use Proxy',
        // 306 is deprecated but reserved
        307 => 'Temporary Redirect',
        308 => 'Permanent Redirect',    // RFC7238
        // Client Error 4xx
        400 => 'Bad Request',
        401 => 'Unauthorized',
        402 => 'Payment Required',
        403 => 'Forbidden',
        404 => 'Not Found',
        405 => 'Method Not Allowed',
        406 => 'Not Acceptable',
        407 => 'Proxy Authentication Required',
        408 => 'Request Timeout',
        409 => 'Conflict',
        410 => 'Gone',
        411 => 'Length Required',
        412 => 'Precondition Failed',
        413 => 'Payload Too Large',
        414 => 'URI Too Long',
        415 => 'Unsupported Media Type',
        416 => 'Range Not Satisfiable',
        417 => 'Expectation Failed',
        422 => 'Unprocessable Entity',                                        // RFC4918
        423 => 'Locked',                                                      // RFC4918
        424 => 'Failed Dependency',                                           // RFC4918
        425 => 'Reserved for WebDAV advanced collections expired proposal',   // RFC2817
        426 => 'Upgrade Required',                                            // RFC2817
        428 => 'Precondition Required',                                       // RFC6585
        429 => 'Too Many Requests',                                           // RFC6585
        431 => 'Request Header Fields Too Large',                             // RFC6585
        // Server Error 5xx
        500 => 'Internal Server Error',
        501 => 'Not Implemented',
        502 => 'Bad Gateway',
        503 => 'Service Unavailable',
        504 => 'Gateway Timeout',
        505 => 'HTTP Version Not Supported',
        506 => 'Variant Also Negotiates (Experimental)',                      // RFC2295
        507 => 'Insufficient Storage',                                        // RFC4918
        508 => 'Loop Detected',                                               // RFC5842
        510 => 'Not Extended',                                                // RFC2774
        511 => 'Network Authentication Required',                             // RFC6585
    ];

    /**
     * Url prefixes
     */
    const URL_PREFIX = 'https://api.telegram.org/bot';

    /**
     * Url prefix for files
     */
    const FILE_URL_PREFIX = 'https://api.telegram.org/file/bot';

    /**
     * @deprecated
     *
     * Default http status code
     */
    const DEFAULT_STATUS_CODE = 200;

    /**
     * @deprecated
     *
     * Not Modified http status code
     */
    const NOT_MODIFIED_STATUS_CODE = 304;

    /**
     * @deprecated
     *
     * Limits for tracked ids
     */
    const MAX_TRACKED_EVENTS = 200;

    /**
     * @var HttpClientInterface
     */
    private $httpClient;

    /**
     * @var string
     */
    private $token;

    /**
     * @var string
     */
    private $endpoint;

    /**
     * @var string|null
     */
    private $fileEndpoint;

    /**
     * @param string $token Telegram Bot API token
     * @param HttpClientInterface|null $httpClient
     * @param string|null $endpoint
     */
    public function __construct($token, ?HttpClientInterface $httpClient = null, $endpoint = null)
    {
        $this->token = $token;
        $this->endpoint = ($endpoint ?: self::URL_PREFIX) . $token;
        $this->fileEndpoint = $endpoint ? null : (self::FILE_URL_PREFIX . $token);

        $this->httpClient = $httpClient ?: new CurlHttpClient();
    }

    /**
     * @param string $rawData
     * @param int|null $authDateDiff
     * @return bool
     */
    public function validateWebAppData($rawData, $authDateDiff = null)
    {
        parse_str($rawData, $data);

        $sign = $data['hash'];
        unset($data['hash']);

        if ($authDateDiff && (time() - $data['auth_date'] > $authDateDiff)) {
            return false;
        }

        ksort($data);
        $checkString = '';
        foreach ($data as $k => $v) {
            $checkString .= "$k=$v\n";
        }
        $checkString = trim($checkString);

        $secret = hash_hmac('sha256', $this->token, 'WebAppData', true);

        return bin2hex(hash_hmac('sha256', $checkString, $secret, true)) === $sign;
    }

    /**
     * @deprecated
     *
     * Set return array
     *
     * @param bool $mode
     *
     * @return $this
     */
    public function setModeObject($mode = true)
    {
        @trigger_error(sprintf('Method "%s::%s" is deprecated', __CLASS__, __METHOD__), \E_USER_DEPRECATED);

        return $this;
    }

    /**
     * @deprecated
     *
     * Call method
     *
     * @param string $method
     * @param array|null $data
     * @param int|null $timeout
     *
     * @return mixed
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function call($method, ?array $data = null, $timeout = null)
    {
        if ($timeout !== null) {
            @trigger_error(sprintf('Passing $timeout parameter in %s::%s is deprecated. Use http client options', __CLASS__, __METHOD__), \E_USER_DEPRECATED);
        }

        $endpoint = $this->endpoint . '/' . $method;

        if (null !== $data) {
            // A null value is a parameter the caller didn't pass. It must not reach the request at all: the curl
            // client would send it as an empty string, which Telegram rejects for some parameters (an empty
            // rich_message fails editMessageText). Filtering here also covers custom HttpClientInterface
            // implementations. Every other value, including '', false, 0 and '0', is meaningful and is sent.
            $data = array_filter($data, static fn (mixed $value): bool => null !== $value);
        }

        return $this->httpClient->request($endpoint, $data);
    }

    /**
     * Get file contents via cURL
     *
     * @param string $fileId
     *
     * @return string
     *
     * @throws HttpException
     * @throws Exception
     */
    public function downloadFile($fileId)
    {
        $file = $this->getFile($fileId);
        if (!$path = $file->getFilePath()) {
            throw new Exception('Empty file_path property');
        }
        if (!$this->fileEndpoint) {
            return file_get_contents($path);
        }

        return $this->httpClient->download($this->fileEndpoint . '/' . $path);
    }

    public function getFileUrl(): string
    {
        return $this->fileEndpoint;
    }

    /**
     * @deprecated
     *
     * Response validation
     *
     * @param \CurlHandle $curl
     * @param string|false|null $response
     *
     * @throws HttpException
     *
     * @return void
     */
    public static function curlValidate($curl, $response = null)
    {
        @trigger_error(sprintf('Method "%s::%s" is deprecated', __CLASS__, __METHOD__), \E_USER_DEPRECATED);

        if ($response) {
            $json = json_decode($response, true) ?: [];
        } else {
            $json = [];
        }
        if (($httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE))
            && !in_array($httpCode, [self::DEFAULT_STATUS_CODE, self::NOT_MODIFIED_STATUS_CODE])
        ) {
            $errorDescription = array_key_exists('description', $json) ? $json['description'] : self::$codes[$httpCode];
            $errorParameters = array_key_exists('parameters', $json) ? $json['parameters'] : [];
            throw new HttpException($errorDescription, $httpCode, null, $errorParameters);
        }
    }

    /**
     * JSON validation
     *
     * @param string $jsonString
     * @param bool $asArray
     *
     * @return object|array
     * @throws InvalidJsonException
     */
    public static function jsonValidate($jsonString, $asArray)
    {
        $json = json_decode($jsonString, $asArray);

        if (json_last_error() != JSON_ERROR_NONE) {
            throw new InvalidJsonException(json_last_error_msg(), json_last_error());
        }

        return $json;
    }

    /**
     * Adds the ephemeral message parameters to the request data of a sending method.
     *
     * Nothing is added when no parameter is set, so that a regular (non-ephemeral) message is sent
     * exactly as before. Since Bot API 10.3 the parameters are sent as a single JSON-serialized
     * `ephemeral_message_parameters` object; passing the receiver identifier and the callback query
     * identifier separately is still supported as a shorthand.
     *
     * @param array $data
     * @param EphemeralMessageParameters|int|null $ephemeralMessageParameters For outgoing ephemeral messages, the
     *                                                                        parameters of the message, or just the
     *                                                                        unique identifier of the user who will
     *                                                                        receive it.
     * @param string|null $callbackQueryId For outgoing ephemeral messages, identifier of the callback query
     *                                     which triggered the message if any. Ignored when the parameters are
     *                                     given as an EphemeralMessageParameters object.
     *
     * @return array
     */
    protected function withEphemeralParams(array $data, $ephemeralMessageParameters = null, $callbackQueryId = null)
    {
        if (null === $ephemeralMessageParameters && null === $callbackQueryId) {
            return $data;
        }

        if (!$ephemeralMessageParameters instanceof EphemeralMessageParameters) {
            $ephemeralMessageParameters = new EphemeralMessageParameters($ephemeralMessageParameters, $callbackQueryId);
        }

        $data['ephemeral_message_parameters'] = $ephemeralMessageParameters->toJson();

        return $data;
    }

    /**
     * Use this method to send text messages. On success, the sent \TelegramBot\Api\Types\Message is returned.
     *
     * @param int|float|string $chatId
     * @param string $text
     * @param string|null $parseMode
     * @param bool $disablePreview
     * @param int|null $replyToMessageId
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply|null $replyMarkup
     * @param bool $disableNotification
     * @param int|null $messageThreadId
     * @param bool|null $protectContent
     * @param bool|null $allowSendingWithoutReply
     * @param ReplyParameters|null $replyParameters Description of the message to reply to.
     * @param LinkPreviewOptions|null $linkPreviewOptions Link preview generation options for the message.
     * @param EphemeralMessageParameters|int|null $ephemeralMessageParameters For outgoing ephemeral messages, the parameters of the message, or just the unique identifier of the user who will receive it; for group and supergroup chats only.
     * @param string|null $callbackQueryId For outgoing ephemeral messages, identifier of the callback query which triggered the message if any. Ignored when $ephemeralMessageParameters is an EphemeralMessageParameters object.
     *
     * @return Message
     * @throws InvalidArgumentException
     * @throws Exception
     */
    public function sendMessage(
        $chatId,
        $text,
        $parseMode = null,
        $disablePreview = false,
        $replyToMessageId = null,
        $replyMarkup = null,
        $disableNotification = false,
        $messageThreadId = null,
        $protectContent = null,
        $allowSendingWithoutReply = null,
        $replyParameters = null,
        $linkPreviewOptions = null,
        $ephemeralMessageParameters = null,
        $callbackQueryId = null
    ) {
        if (null !== $replyToMessageId || null !== $allowSendingWithoutReply) {
            @trigger_error(
                'setting $replyToMessageId or $allowSendingWithoutReply is now deprecated use $replyParameters instead',
                E_USER_DEPRECATED
            );

            $replyParameters = new ReplyParameters();
            $replyParameters->map([
                'message_id' => $replyToMessageId,
                'allow_sending_without_reply' => (bool) $allowSendingWithoutReply
            ]);
        }

        if (null === $linkPreviewOptions && false !== $disablePreview) {
            @trigger_error('setting $disablePreview is now deprecated use $linkPreviewOptions instead', E_USER_DEPRECATED);

            $linkPreviewOptions = new LinkPreviewOptions();
            $linkPreviewOptions->map([
                'is_disabled' => $disablePreview
            ]);
        }

        return Message::fromResponse($this->call('sendMessage', $this->withEphemeralParams([
            'chat_id' => $chatId,
            'text' => $text,
            'message_thread_id' => $messageThreadId,
            'parse_mode' => $parseMode,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
            'disable_notification' => (bool) $disableNotification,
            'protect_content' => (bool) $protectContent,
            'reply_parameters' => is_null($replyParameters) ? $replyParameters : $replyParameters->toJson(),
            'link_preview_options' => is_null($linkPreviewOptions) ? $linkPreviewOptions : $linkPreviewOptions->toJson()
        ], $ephemeralMessageParameters, $callbackQueryId)));
    }

    /**
     * Use this method to send rich messages.
     * If the message contains a block with a media element, then the bot must have the right to send the media
     * to the chat. On success, the sent \TelegramBot\Api\Types\Message is returned.
     *
     * New files can be uploaded the same way as for sendMediaGroup: reference them from the blocks with
     * "attach://<name>" and pass the ["<name>" => new \CURLFile(...)] pairs in $attachments.
     *
     * @param int|float|string $chatId Unique identifier for the target chat or username of the target bot,
     *                                 supergroup or channel in the format @username
     * @param InputRichMessage $richMessage The message to be sent
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply|null $replyMarkup
     * @param bool $disableNotification Sends the message silently. Users will receive a notification with no sound.
     * @param bool|null $protectContent Protects the contents of the sent message from forwarding and saving
     * @param ReplyParameters|null $replyParameters Description of the message to reply to
     * @param int|null $messageThreadId Unique identifier for the target message thread (topic) of a forum
     * @param int|null $directMessagesTopicId Identifier of the direct messages topic to which the message will be sent
     * @param EphemeralMessageParameters|int|null $ephemeralMessageParameters For outgoing ephemeral messages, the
     *                                                                        parameters of the message, or just the
     *                                                                        unique identifier of the user who will
     *                                                                        receive it.
     * @param string|null $callbackQueryId For outgoing ephemeral messages, identifier of the callback query which
     *                                     triggered the message if any. Ignored when $ephemeralMessageParameters is
     *                                     an EphemeralMessageParameters object.
     * @param string|null $businessConnectionId Unique identifier of the business connection on behalf of which
     *                                          the message will be sent
     * @param string|null $messageEffectId Unique identifier of the message effect to be added to the message;
     *                                     for private chats only
     * @param bool|null $allowPaidBroadcast Pass True to allow up to 1000 messages per second for a fee
     * @param array $attachments Files to upload, keyed by the name used in the "attach://<name>" references
     *
     * @return Message
     * @throws Exception
     * @throws HttpException
     * @throws InvalidArgumentException
     * @throws InvalidJsonException
     */
    public function sendRichMessage(
        $chatId,
        InputRichMessage $richMessage,
        $replyMarkup = null,
        $disableNotification = false,
        $protectContent = null,
        $replyParameters = null,
        $messageThreadId = null,
        $directMessagesTopicId = null,
        $ephemeralMessageParameters = null,
        $callbackQueryId = null,
        $businessConnectionId = null,
        $messageEffectId = null,
        $allowPaidBroadcast = null,
        $attachments = []
    ) {
        $richMessage->assertValid();

        return Message::fromResponse($this->call('sendRichMessage', $this->withEphemeralParams([
            'business_connection_id' => $businessConnectionId,
            'chat_id' => $chatId,
            'message_thread_id' => $messageThreadId,
            'direct_messages_topic_id' => $directMessagesTopicId,
            'rich_message' => $richMessage->toJson(),
            'disable_notification' => (bool) $disableNotification,
            'protect_content' => (bool) $protectContent,
            'allow_paid_broadcast' => $allowPaidBroadcast,
            'message_effect_id' => $messageEffectId,
            'reply_parameters' => is_null($replyParameters) ? $replyParameters : $replyParameters->toJson(),
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
        ], $ephemeralMessageParameters, $callbackQueryId) + $attachments));
    }

    /**
     * Use this method to stream a partial rich message to a user while the message is being generated.
     *
     * Note that the streamed draft is ephemeral and acts as a temporary 30-second preview: once the output is
     * finalized, you must call sendRichMessage with the complete message to persist it in the user's chat.
     * Direct upload of new files and explicit upload of files by a URL isn't supported.
     *
     * Returns True on success.
     *
     * @param int $chatId Unique identifier for the target private chat
     * @param int $draftId Unique identifier of the message draft; must be non-zero. Changes to drafts with the
     *                     same identifier are animated. Otherwise, the draft is replaced without animation.
     * @param InputRichMessage $richMessage The partial message to be streamed
     * @param int|null $messageThreadId Unique identifier for the target message thread
     * @param bool|null $canStop Pass True to show the user a button to stop further drafts. The bot will receive
     *                           an Update "stopped_message_generation" if the user presses the button.
     * @param bool|null $keepOnStop Pass True to keep the draft in the chat when the button is pressed
     *
     * @return bool
     * @throws Exception
     * @throws HttpException
     * @throws InvalidArgumentException
     * @throws InvalidJsonException
     */
    public function sendRichMessageDraft(
        $chatId,
        $draftId,
        InputRichMessage $richMessage,
        $messageThreadId = null,
        $canStop = null,
        $keepOnStop = null
    ) {
        $richMessage->assertValid();

        return $this->call('sendRichMessageDraft', [
            'chat_id' => $chatId,
            'message_thread_id' => $messageThreadId,
            'draft_id' => $draftId,
            'rich_message' => $richMessage->toJson(),
            'can_stop' => $canStop,
            'keep_on_stop' => $keepOnStop,
        ]);
    }

    /**
     * @param int|string $chatId
     * @param int|string $fromChatId
     * @param int $messageId
     * @param string|null $caption
     * @param string|null $parseMode
     * @param ArrayOfMessageEntity|null $captionEntities
     * @param bool $disableNotification
     * @param int|null $replyToMessageId
     * @param bool $allowSendingWithoutReply
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply|null $replyMarkup
     * @param int|null $messageThreadId
     * @param bool|null $protectContent
     * @param ReplyParameters|null $replyParameters Description of the message to reply to.
     *
     * @return MessageId
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function copyMessage(
        $chatId,
        $fromChatId,
        $messageId,
        $caption = null,
        $parseMode = null,
        $captionEntities = null,
        $disableNotification = false,
        $replyToMessageId = null,
        $allowSendingWithoutReply = null,
        $replyMarkup = null,
        $messageThreadId = null,
        $protectContent = null,
        $replyParameters = null,
    ) {
        if (null !== $replyToMessageId || null !== $allowSendingWithoutReply) {
            @trigger_error(
                'setting $replyToMessageId or $allowSendingWithoutReply is now deprecated use $replyParameters instead',
                E_USER_DEPRECATED
            );

            $replyParameters = new ReplyParameters();
            $replyParameters->map([
                'message_id' => $replyToMessageId,
                'allow_sending_without_reply' => (bool) $allowSendingWithoutReply
            ]);
        }

        $data = [
            'chat_id' => $chatId,
            'from_chat_id' => $fromChatId,
            'message_id' => (int)$messageId,
            'parse_mode' => $parseMode,
            'caption_entities' => $captionEntities,
            'disable_notification' => (bool)$disableNotification,
            'message_thread_id' => $messageThreadId,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
            'protect_content' => (bool)$protectContent,
            'reply_parameters' => is_null($replyParameters) ? $replyParameters : $replyParameters->toJson()
        ];

        if ($caption !== null) {
            $data['caption'] = $caption;
        }

        return MessageId::fromResponse($this->call('copyMessage', $data));
    }

    /**
     * Use this method to send phone contacts
     *
     * @param int|string $chatId chat_id or @channel_name
     * @param string $phoneNumber
     * @param string $firstName
     * @param string $lastName
     * @param int|null $replyToMessageId
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply|null $replyMarkup
     * @param bool $disableNotification
     * @param int|null $messageThreadId
     * @param bool|null $protectContent
     * @param bool|null $allowSendingWithoutReply
     * @param ReplyParameters|null $replyParameters Description of the message to reply to.
     * @param EphemeralMessageParameters|int|null $ephemeralMessageParameters For outgoing ephemeral messages, the parameters of the message, or just the unique identifier of the user who will receive it; for group and supergroup chats only.
     * @param string|null $callbackQueryId For outgoing ephemeral messages, identifier of the callback query which triggered the message if any. Ignored when $ephemeralMessageParameters is an EphemeralMessageParameters object.
     *
     * @return Message
     * @throws Exception
     */
    public function sendContact(
        $chatId,
        $phoneNumber,
        $firstName,
        $lastName = null,
        $replyToMessageId = null,
        $replyMarkup = null,
        $disableNotification = false,
        $messageThreadId = null,
        $protectContent = null,
        $allowSendingWithoutReply = null,
        $replyParameters = null,
        $ephemeralMessageParameters = null,
        $callbackQueryId = null
    ) {
        if (null !== $replyToMessageId || null !== $allowSendingWithoutReply) {
            @trigger_error(
                'setting $replyToMessageId or $allowSendingWithoutReply is now deprecated use $replyParameters instead',
                E_USER_DEPRECATED
            );

            $replyParameters = new ReplyParameters();
            $replyParameters->map([
                'message_id' => $replyToMessageId,
                'allow_sending_without_reply' => (bool) $allowSendingWithoutReply
            ]);
        }

        return Message::fromResponse($this->call('sendContact', $this->withEphemeralParams([
            'chat_id' => $chatId,
            'phone_number' => $phoneNumber,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'message_thread_id' => $messageThreadId,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
            'disable_notification' => (bool) $disableNotification,
            'protect_content' => (bool) $protectContent,
            'reply_parameters' => is_null($replyParameters) ? $replyParameters : $replyParameters->toJson()
        ], $ephemeralMessageParameters, $callbackQueryId)));
    }

    /**
     * Use this method when you need to tell the user that something is happening on the bot's side.
     * The status is set for 5 seconds or less (when a message arrives from your bot,
     * Telegram clients clear its typing status).
     *
     * We only recommend using this method when a response from the bot will take a noticeable amount of time to arrive.
     *
     * Type of action to broadcast. Choose one, depending on what the user is about to receive:
     * `typing` for text messages, `upload_photo` for photos, `record_video` or `upload_video` for videos,
     * `record_audio` or upload_audio for audio files, `upload_document` for general files,
     * `find_location` for location data.
     *
     * @param int $chatId
     * @param string $action
     *
     * @return bool
     * @throws Exception
     */
    public function sendChatAction($chatId, $action)
    {
        return $this->call('sendChatAction', [
            'chat_id' => $chatId,
            'action' => $action,
        ]);
    }

    /**
     * Use this method to get a list of profile pictures for a user.
     *
     * @param int $userId
     * @param int $offset
     * @param int $limit
     *
     * @return UserProfilePhotos
     * @throws Exception
     */
    public function getUserProfilePhotos($userId, $offset = 0, $limit = 100)
    {
        return UserProfilePhotos::fromResponse($this->call('getUserProfilePhotos', [
            'user_id' => (int) $userId,
            'offset' => (int) $offset,
            'limit' => (int) $limit,
        ]));
    }

    /**
     * Use this method to specify a url and receive incoming updates via an outgoing webhook.
     * Whenever there is an update for the bot, we will send an HTTPS POST request to the specified url,
     * containing a JSON-serialized Update.
     * In case of an unsuccessful request, we will give up after a reasonable amount of attempts.
     *
     * @param string $url HTTPS url to send updates to. Use an empty string to remove webhook integration
     * @param \CURLFile|string $certificate Upload your public key certificate
     *                                      so that the root certificate in use can be checked
     * @param string|null $ipAddress The fixed IP address which will be used to send webhook requests
     *                               instead of the IP address resolved through DNS
     * @param int|null $maxConnections The maximum allowed number of simultaneous HTTPS connections to the webhook
     *                                 for update delivery, 1-100. Defaults to 40. Use lower values to limit
     *                                 the load on your bot's server, and higher values to increase your bot's throughput.
     * @param array|string|null $allowedUpdates A JSON-serialized list of the update types you want your bot to receive.
     *                                          For example, specify [“message”, “edited_channel_post”, “callback_query”]
     *                                          to only receive updates of these types. See Update for a complete list of available update types.
     *                                          Specify an empty list to receive all update types except chat_member (default).
     *                                          If not specified, the previous setting will be used.
     *                                          Please note that this parameter doesn't affect updates created before the call to the setWebhook,
     *                                          so unwanted updates may be received for a short period of time.
     * @param bool|null $dropPendingUpdates Pass True to drop all pending updates
     * @param string|null $secretToken A secret token to be sent in a header “X-Telegram-Bot-Api-Secret-Token” in every webhook request,
     *                                 1-256 characters. Only characters A-Z, a-z, 0-9, _ and - are allowed.
     *                                 The header is useful to ensure that the request comes from a webhook set by you.
     *
     * @return string
     *
     * @throws Exception
     */
    public function setWebhook(
        $url = '',
        $certificate = null,
        $ipAddress = null,
        $maxConnections = 40,
        $allowedUpdates = null,
        $dropPendingUpdates = false,
        $secretToken = null
    ) {
        return $this->call('setWebhook', [
            'url' => $url,
            'certificate' => $certificate,
            'ip_address' => $ipAddress,
            'max_connections' => $maxConnections,
            'allowed_updates' => \is_array($allowedUpdates) ? json_encode($allowedUpdates) : $allowedUpdates,
            'drop_pending_updates' => $dropPendingUpdates,
            'secret_token' => $secretToken
        ]);
    }

    /**
     * Use this method to clear webhook and use getUpdates again!
     *
     * @param bool $dropPendingUpdates Pass True to drop all pending updates
     *
     * @return mixed
     *
     * @throws Exception
     */
    public function deleteWebhook($dropPendingUpdates = false)
    {
        return $this->call('deleteWebhook', ['drop_pending_updates' => $dropPendingUpdates]);
    }

    /**
     * Use this method to get current webhook status. Requires no parameters.
     * On success, returns a WebhookInfo object. If the bot is using getUpdates,
     * will return an object with the url field empty.
     *
     * @return WebhookInfo
     * @throws Exception
     * @throws InvalidArgumentException
     */
    public function getWebhookInfo()
    {
        return WebhookInfo::fromResponse($this->call('getWebhookInfo'));
    }

    /**
     * A simple method for testing your bot's authentication token. Requires no parameters.
     * Returns information about the bot in the form of a BotFullInfo object.
     *
     * BotFullInfo extends User, so code that expects the User returned before Bot API 10.5 keeps working.
     *
     * @return BotFullInfo
     * @throws Exception
     * @throws InvalidArgumentException
     */
    public function getMe()
    {
        return BotFullInfo::fromResponse($this->call('getMe'));
    }

    /**
     * Use this method to receive incoming updates using long polling.
     * An Array of Update objects is returned.
     *
     * Notes
     * 1. This method will not work if an outgoing webhook is set up.
     * 2. In order to avoid getting duplicate updates, recalculate offset after each server response.
     *
     * @param int $offset
     * @param int $limit
     * @param int $timeout
     *
     * @return Update[]
     * @throws Exception
     * @throws InvalidArgumentException
     */
    public function getUpdates($offset = 0, $limit = 100, $timeout = 0)
    {
        $updates = ArrayOfUpdates::fromResponse($this->call('getUpdates', [
            'offset' => $offset,
            'limit' => $limit,
            'timeout' => $timeout,
        ]));

        return $updates;
    }

    /**
     * Use this method to send point on the map. On success, the sent Message is returned.
     *
     * @param int|string $chatId
     * @param float $latitude
     * @param float $longitude
     * @param int|null $replyToMessageId
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply|null $replyMarkup
     * @param bool $disableNotification
     * @param null|int $livePeriod
     * @param int|null $messageThreadId
     * @param bool|null $protectContent
     * @param bool|null $allowSendingWithoutReply
     * @param ReplyParameters|null $replyParameters Description of the message to reply to.
     * @param EphemeralMessageParameters|int|null $ephemeralMessageParameters For outgoing ephemeral messages, the parameters of the message, or just the unique identifier of the user who will receive it; for group and supergroup chats only.
     * @param string|null $callbackQueryId For outgoing ephemeral messages, identifier of the callback query which triggered the message if any. Ignored when $ephemeralMessageParameters is an EphemeralMessageParameters object.
     *
     * @return Message
     *
     * @throws Exception
     */
    public function sendLocation(
        $chatId,
        $latitude,
        $longitude,
        $replyToMessageId = null,
        $replyMarkup = null,
        $disableNotification = false,
        $livePeriod = null,
        $messageThreadId = null,
        $protectContent = null,
        $allowSendingWithoutReply = null,
        $replyParameters = null,
        $ephemeralMessageParameters = null,
        $callbackQueryId = null
    ) {
        if (null !== $replyToMessageId || null !== $allowSendingWithoutReply) {
            @trigger_error(
                'setting $replyToMessageId or $allowSendingWithoutReply is now deprecated use $replyParameters instead',
                E_USER_DEPRECATED
            );

            $replyParameters = new ReplyParameters();
            $replyParameters->map([
                'message_id' => $replyToMessageId,
                'allow_sending_without_reply' => (bool) $allowSendingWithoutReply
            ]);
        }

        return Message::fromResponse($this->call('sendLocation', $this->withEphemeralParams([
            'chat_id' => $chatId,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'live_period' => $livePeriod,
            'message_thread_id' => $messageThreadId,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
            'disable_notification' => (bool) $disableNotification,
            'protect_content' => (bool) $protectContent,
            'reply_parameters' => is_null($replyParameters) ? $replyParameters : $replyParameters->toJson()
        ], $ephemeralMessageParameters, $callbackQueryId)));
    }

    /**
     * Use this method to edit live location messages sent by the bot or via the bot (for inline bots).
     * On success, if the edited message is not an inline message, the edited Message is returned, otherwise True is returned.
     *
     * @param int|string $chatId
     * @param int $messageId
     * @param string $inlineMessageId
     * @param float $latitude
     * @param float $longitude
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply|null $replyMarkup
     *
     * @return Message|true
     *
     * @throws Exception
     */
    public function editMessageLiveLocation(
        $chatId,
        $messageId,
        $inlineMessageId,
        $latitude,
        $longitude,
        $replyMarkup = null
    ) {
        $response = $this->call('editMessageLiveLocation', [
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'inline_message_id' => $inlineMessageId,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
        ]);
        if ($response === true) {
            return true;
        }

        return Message::fromResponse($response);
    }

    /**
     * Use this method to stop updating a live location message sent by the bot or via the bot (for inline bots) before
     * live_period expires.
     * On success, if the message is not an inline message, the edited Message is returned, otherwise True is returned.
     *
     * @param int|string $chatId
     * @param int $messageId
     * @param string $inlineMessageId
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply|null $replyMarkup
     *
     * @return Message|true
     *
     * @throws Exception
     */
    public function stopMessageLiveLocation(
        $chatId,
        $messageId,
        $inlineMessageId,
        $replyMarkup = null
    ) {
        $response = $this->call('stopMessageLiveLocation', [
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'inline_message_id' => $inlineMessageId,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
        ]);
        if ($response === true) {
            return true;
        }

        return Message::fromResponse($response);
    }

    /**
     * Use this method to send information about a venue. On success, the sent Message is returned.
     *
     * @param int|string $chatId chat_id or @channel_name
     * @param float $latitude
     * @param float $longitude
     * @param string $title
     * @param string $address
     * @param string|null $foursquareId
     * @param int|null $replyToMessageId
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply|null $replyMarkup
     * @param bool $disableNotification
     * @param int|null $messageThreadId
     * @param bool|null $protectContent
     * @param bool|null $allowSendingWithoutReply
     * @param ReplyParameters|null $replyParameters Description of the message to reply to.
     * @param EphemeralMessageParameters|int|null $ephemeralMessageParameters For outgoing ephemeral messages, the parameters of the message, or just the unique identifier of the user who will receive it; for group and supergroup chats only.
     * @param string|null $callbackQueryId For outgoing ephemeral messages, identifier of the callback query which triggered the message if any. Ignored when $ephemeralMessageParameters is an EphemeralMessageParameters object.
     *
     * @return Message
     * @throws Exception
     */
    public function sendVenue(
        $chatId,
        $latitude,
        $longitude,
        $title,
        $address,
        $foursquareId = null,
        $replyToMessageId = null,
        $replyMarkup = null,
        $disableNotification = false,
        $messageThreadId = null,
        $protectContent = null,
        $allowSendingWithoutReply = null,
        $replyParameters = null,
        $ephemeralMessageParameters = null,
        $callbackQueryId = null
    ) {
        if (null !== $replyToMessageId || null !== $allowSendingWithoutReply) {
            @trigger_error(
                'setting $replyToMessageId or $allowSendingWithoutReply is now deprecated use $replyParameters instead',
                E_USER_DEPRECATED
            );

            $replyParameters = new ReplyParameters();
            $replyParameters->map([
                'message_id' => $replyToMessageId,
                'allow_sending_without_reply' => (bool) $allowSendingWithoutReply
            ]);
        }

        return Message::fromResponse($this->call('sendVenue', $this->withEphemeralParams([
            'chat_id' => $chatId,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'title' => $title,
            'address' => $address,
            'foursquare_id' => $foursquareId,
            'message_thread_id' => $messageThreadId,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
            'disable_notification' => (bool) $disableNotification,
            'protect_content' => (bool) $protectContent,
            'reply_parameters' => is_null($replyParameters) ? $replyParameters : $replyParameters->toJson()
        ], $ephemeralMessageParameters, $callbackQueryId)));
    }

    /**
     * Use this method to send .webp stickers. On success, the sent Message is returned.
     *
     * @param int|string $chatId chat_id or @channel_name
     * @param \CURLFile|string $sticker
     * @param int|null $replyToMessageId
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply|null $replyMarkup
     * @param bool $disableNotification Sends the message silently. Users will receive a notification with no sound.
     * @param bool $protectContent Protects the contents of the sent message from forwarding and saving
     * @param bool $allowSendingWithoutReply Pass True if the message should be sent even if the specified replied-to message is not found
     * @param string|null $messageThreadId
     * @param ReplyParameters|null $replyParameters Description of the message to reply to.
     * @param EphemeralMessageParameters|int|null $ephemeralMessageParameters For outgoing ephemeral messages, the parameters of the message, or just the unique identifier of the user who will receive it; for group and supergroup chats only.
     * @param string|null $callbackQueryId For outgoing ephemeral messages, identifier of the callback query which triggered the message if any. Ignored when $ephemeralMessageParameters is an EphemeralMessageParameters object.
     *
     * @return Message
     * @throws InvalidArgumentException
     * @throws Exception
     */
    public function sendSticker(
        $chatId,
        $sticker,
        $replyToMessageId = null,
        $replyMarkup = null,
        $disableNotification = false,
        $protectContent = false,
        $allowSendingWithoutReply = null,
        $messageThreadId = null,
        $replyParameters = null,
        $ephemeralMessageParameters = null,
        $callbackQueryId = null
    ) {
        if (null !== $replyToMessageId || null !== $allowSendingWithoutReply) {
            @trigger_error(
                'setting $replyToMessageId or $allowSendingWithoutReply is now deprecated use $replyParameters instead',
                E_USER_DEPRECATED
            );

            $replyParameters = new ReplyParameters();
            $replyParameters->map([
                'message_id' => $replyToMessageId,
                'allow_sending_without_reply' => (bool) $allowSendingWithoutReply
            ]);
        }

        return Message::fromResponse($this->call('sendSticker', $this->withEphemeralParams([
            'chat_id' => $chatId,
            'sticker' => $sticker,
            'message_thread_id' => $messageThreadId,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
            'disable_notification' => (bool) $disableNotification,
            'protect_content' => (bool) $protectContent,
            'reply_parameters' => is_null($replyParameters) ? $replyParameters : $replyParameters->toJson()
        ], $ephemeralMessageParameters, $callbackQueryId)));
    }

    /**
     * Use this method to get a sticker set. On success, a StickerSet object is returned.
     *
     * @param string $name Name of the sticker set
     * @return StickerSet
     * @throws InvalidArgumentException
     * @throws Exception
     */
    public function getStickerSet($name)
    {
        return StickerSet::fromResponse($this->call('getStickerSet', [
            'name' => $name,
        ]));
    }

    /**
     * Use this method to get information about custom emoji stickers by their identifiers.
     * Returns an Array of Sticker objects.
     *
     * @param string[] $customEmojiIds List of custom emoji identifiers. At most 200 custom emoji identifiers
     *                                 can be specified.
     * @return Sticker[]
     * @throws InvalidArgumentException
     * @throws Exception
     *
     * @author bernard-ng <bernard@devscast.tech>
     */
    public function getCustomEmojiStickers(array $customEmojiIds)
    {
        return ArrayOfSticker::fromResponse($this->call('getCustomEmojiStickers', [
            'custom_emoji_ids' => json_encode(array_values($customEmojiIds)),
        ]));
    }

    /**
     * Use this method to upload a file with a sticker for later use in the createNewStickerSet,
     * addStickerToSet, or replaceStickerInSet methods (the file can be used multiple times).
     * Returns the uploaded File on success.
     *
     * @param int $userId User identifier of sticker file owner
     * @param \CURLFile|\CURLStringFile $sticker A file with the sticker in .WEBP, .PNG, .TGS, or .WEBM format.
     *                                           See https://core.telegram.org/stickers for technical requirements.
     * @param string $stickerFormat Format of the sticker, must be one of "static", "animated", "video"
     *
     * @return File
     *
     * @throws InvalidArgumentException
     * @throws Exception
     */
    public function uploadStickerFile($userId, $sticker, $stickerFormat)
    {
        return File::fromResponse($this->call('uploadStickerFile', [
            'user_id' => $userId,
            'sticker' => $sticker,
            'sticker_format' => $stickerFormat,
        ]));
    }

    /**
     * Use this method to create a new sticker set owned by a user.
     * The bot will be able to edit the sticker set thus created. Returns True on success.
     *
     * To upload new files, reference them from InputSticker::$sticker with "attach://<name>" and pass the
     * ["<name>" => new \CURLFile(...)] pairs in $attachments.
     *
     * @param int $userId User identifier of created sticker set owner
     * @param string $name Short name of sticker set, to be used in t.me/addstickers/ URLs (e.g., animals).
     *                     Can contain only English letters, digits and underscores. Must begin with a letter,
     *                     can't contain consecutive underscores and must end in "_by_<bot_username>".
     *                     <bot_username> is case insensitive. 1-64 characters.
     * @param string $title Sticker set title, 1-64 characters
     * @param InputSticker[] $stickers A list of 1-50 initial stickers to be added to the sticker set
     * @param string|null $stickerType Type of stickers in the set, pass "regular", "mask", or "custom_emoji".
     *                                 By default, a regular sticker set is created.
     * @param bool|null $needsRepainting Pass True if stickers in the sticker set must be repainted to the color
     *                                   of text when used in messages, the accent color if used as emoji status,
     *                                   white on chat photos, or another appropriate color based on context;
     *                                   for custom emoji sticker sets only
     * @param array<string, \CURLFile|\CURLStringFile> $attachments Files to upload, keyed by the name used
     *                                                              in the "attach://<name>" references
     *
     * @return bool
     *
     * @throws InvalidArgumentException
     * @throws Exception
     *
     * @author bernard-ng <bernard@devscast.tech>
     */
    public function createNewStickerSet(
        $userId,
        $name,
        $title,
        array $stickers,
        $stickerType = null,
        $needsRepainting = null,
        $attachments = []
    ) {
        return $this->call('createNewStickerSet', [
            'user_id' => $userId,
            'name' => $name,
            'title' => $title,
            'stickers' => $this->encodeInputStickers($stickers),
            'sticker_type' => $stickerType,
            'needs_repainting' => $needsRepainting,
        ] + $attachments);
    }

    /**
     * Use this method to add a new sticker to a set created by the bot. Emoji sticker sets can have up to
     * 200 stickers. Other sticker sets can have up to 120 stickers. Returns True on success.
     *
     * To upload a new file, reference it from InputSticker::$sticker with "attach://<name>" and pass the
     * ["<name>" => new \CURLFile(...)] pair in $attachments.
     *
     * @param int $userId User identifier of sticker set owner
     * @param string $name Sticker set name
     * @param InputSticker $sticker Information about the added sticker. If exactly the same sticker had already
     *                              been added to the set, then the set isn't changed.
     * @param array<string, \CURLFile|\CURLStringFile> $attachments Files to upload, keyed by the name used
     *                                                              in the "attach://<name>" reference
     *
     * @return bool
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function addStickerToSet($userId, $name, InputSticker $sticker, $attachments = [])
    {
        return $this->call('addStickerToSet', [
            'user_id' => $userId,
            'name' => $name,
            'sticker' => $sticker->toJson(),
        ] + $attachments);
    }

    /**
     * Use this method to replace an existing sticker in a sticker set with a new one. The method is equivalent
     * to calling deleteStickerFromSet, then addStickerToSet, then setStickerPositionInSet. Returns True on success.
     *
     * To upload a new file, reference it from InputSticker::$sticker with "attach://<name>" and pass the
     * ["<name>" => new \CURLFile(...)] pair in $attachments.
     *
     * @param int $userId User identifier of the sticker set owner
     * @param string $name Sticker set name
     * @param string $oldSticker File identifier of the replaced sticker
     * @param InputSticker $sticker Information about the added sticker. If exactly the same sticker had already
     *                              been added to the set, then the set remains unchanged.
     * @param array<string, \CURLFile|\CURLStringFile> $attachments Files to upload, keyed by the name used
     *                                                              in the "attach://<name>" reference
     *
     * @return bool
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function replaceStickerInSet($userId, $name, $oldSticker, InputSticker $sticker, $attachments = [])
    {
        return $this->call('replaceStickerInSet', [
            'user_id' => $userId,
            'name' => $name,
            'old_sticker' => $oldSticker,
            'sticker' => $sticker->toJson(),
        ] + $attachments);
    }

    /**
     * Use this method to move a sticker in a set created by the bot to a specific position.
     * Returns True on success.
     *
     * @param string $sticker File identifier of the sticker
     * @param int $position New sticker position in the set, zero-based
     *
     * @return bool
     *
     * @throws InvalidArgumentException
     * @throws Exception
     */
    public function setStickerPositionInSet($sticker, $position)
    {
        return $this->call('setStickerPositionInSet', [
            'sticker' => $sticker,
            'position' => $position,
        ]);
    }

    /**
     * Use this method to delete a sticker from a set created by the bot. Returns True on success.
     *
     * @param string $sticker File identifier of the sticker
     *
     * @return bool
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function deleteStickerFromSet($sticker)
    {
        return $this->call('deleteStickerFromSet', [
            'sticker' => $sticker,
        ]);
    }

    /**
     * Use this method to change the list of emoji assigned to a regular or custom emoji sticker.
     * The sticker must belong to a sticker set created by the bot. Returns True on success.
     *
     * @param string $sticker File identifier of the sticker
     * @param string[] $emojiList A list of 1-20 emoji associated with the sticker
     *
     * @return bool
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function setStickerEmojiList($sticker, array $emojiList)
    {
        return $this->call('setStickerEmojiList', [
            'sticker' => $sticker,
            'emoji_list' => json_encode(array_values($emojiList)),
        ]);
    }

    /**
     * Use this method to change search keywords assigned to a regular or custom emoji sticker.
     * The sticker must belong to a sticker set created by the bot. Returns True on success.
     *
     * @param string $sticker File identifier of the sticker
     * @param string[]|null $keywords A list of 0-20 search keywords for the sticker with total length of up
     *                                to 64 characters. Pass null or an empty list to remove the keywords.
     *
     * @return bool
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function setStickerKeywords($sticker, ?array $keywords = null)
    {
        return $this->call('setStickerKeywords', [
            'sticker' => $sticker,
            'keywords' => null === $keywords ? null : json_encode(array_values($keywords)),
        ]);
    }

    /**
     * Use this method to change the mask position of a mask sticker.
     * The sticker must belong to a sticker set that was created by the bot. Returns True on success.
     *
     * @param string $sticker File identifier of the sticker
     * @param MaskPosition|null $maskPosition The position where the mask should be placed on faces.
     *                                        Pass null to remove the mask position.
     *
     * @return bool
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function setStickerMaskPosition($sticker, ?MaskPosition $maskPosition = null)
    {
        return $this->call('setStickerMaskPosition', [
            'sticker' => $sticker,
            'mask_position' => null === $maskPosition ? null : $maskPosition->toJson(),
        ]);
    }

    /**
     * Use this method to set the title of a created sticker set. Returns True on success.
     *
     * @param string $name Sticker set name
     * @param string $title Sticker set title, 1-64 characters
     *
     * @return bool
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function setStickerSetTitle($name, $title)
    {
        return $this->call('setStickerSetTitle', [
            'name' => $name,
            'title' => $title,
        ]);
    }

    /**
     * Use this method to set the thumbnail of a regular or mask sticker set. The format of the thumbnail file
     * must match the format of the stickers in the set. Returns True on success.
     *
     * @param string $name Sticker set name
     * @param int $userId User identifier of the sticker set owner
     * @param string $format Format of the thumbnail, must be one of "static" for a .WEBP or .PNG image,
     *                       "animated" for a .TGS animation, or "video" for a .WEBM video
     * @param \CURLFile|\CURLStringFile|string|null $thumbnail A .WEBP or .PNG image with the thumbnail (100x100px,
     *                                                         up to 128 kilobytes), a .TGS animation (up to
     *                                                         32 kilobytes) or a .WEBM video (up to 32 kilobytes).
     *                                                         Pass a file_id, an HTTP URL (except for animated
     *                                                         and video thumbnails) or upload a new file.
     *                                                         Pass null to drop the thumbnail and use the first
     *                                                         sticker as the thumbnail.
     *
     * @return bool
     *
     * @throws InvalidArgumentException
     * @throws Exception
     */
    public function setStickerSetThumbnail($name, $userId, $format, $thumbnail = null)
    {
        return $this->call('setStickerSetThumbnail', [
            'name' => $name,
            'user_id' => $userId,
            'thumbnail' => $thumbnail,
            'format' => $format,
        ]);
    }

    /**
     * Use this method to set the thumbnail of a custom emoji sticker set. Returns True on success.
     *
     * @param string $name Sticker set name
     * @param string|null $customEmojiId Custom emoji identifier of a sticker from the sticker set; pass an empty
     *                                   string or null to drop the thumbnail and use the first sticker
     *                                   as the thumbnail.
     *
     * @return bool
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function setCustomEmojiStickerSetThumbnail($name, $customEmojiId = null)
    {
        return $this->call('setCustomEmojiStickerSetThumbnail', [
            'name' => $name,
            'custom_emoji_id' => $customEmojiId,
        ]);
    }

    /**
     * Use this method to delete a sticker set that was created by the bot. Returns True on success.
     *
     * @param string $name Sticker set name
     *
     * @return bool
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function deleteStickerSet($name)
    {
        return $this->call('deleteStickerSet', [
            'name' => $name,
        ]);
    }

    /**
     * Serializes a list of stickers for a request.
     *
     * @param InputSticker[] $stickers
     *
     * @return string
     *
     * @throws InvalidArgumentException
     */
    protected function encodeInputStickers(array $stickers)
    {
        return json_encode(array_map(
            /**
             * @param mixed $sticker
             * @return array
             */
            function ($sticker) {
                if (!$sticker instanceof InputSticker) {
                    throw new InvalidArgumentException(sprintf(
                        'Each sticker must be an instance of %s, %s given',
                        InputSticker::class,
                        get_debug_type($sticker)
                    ));
                }

                /** @var array */
                return $sticker->toJson(true);
            },
            array_values($stickers)
        ));
    }

    /**
     * Use this method to send video files,
     * Telegram clients support mp4 videos (other formats may be sent as Document).
     * On success, the sent Message is returned.
     *
     * @param int|string $chatId chat_id or @channel_name
     * @param \CURLFile|string $video
     * @param int|null $duration
     * @param string|null $caption
     * @param int|null $replyToMessageId
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply|null $replyMarkup
     * @param bool $disableNotification
     * @param bool $supportsStreaming Pass True, if the uploaded video is suitable for streaming
     * @param string|null $parseMode
     * @param int|null $messageThreadId
     * @param bool|null $protectContent
     * @param bool|null $allowSendingWithoutReply
     * @param \CURLFile|\CURLStringFile|string|null $thumbnail
     * @param ReplyParameters|null $replyParameters Description of the message to reply to.
     * @param bool $hasSpoiler
     * @param EphemeralMessageParameters|int|null $ephemeralMessageParameters For outgoing ephemeral messages, the parameters of the message, or just the unique identifier of the user who will receive it; for group and supergroup chats only.
     * @param string|null $callbackQueryId For outgoing ephemeral messages, identifier of the callback query which triggered the message if any. Ignored when $ephemeralMessageParameters is an EphemeralMessageParameters object.
     *
     * @return Message
     * @throws InvalidArgumentException
     * @throws Exception
     */
    public function sendVideo(
        $chatId,
        $video,
        $duration = null,
        $caption = null,
        $replyToMessageId = null,
        $replyMarkup = null,
        $disableNotification = false,
        $supportsStreaming = false,
        $parseMode = null,
        $messageThreadId = null,
        $protectContent = null,
        $allowSendingWithoutReply = null,
        $thumbnail = null,
        $replyParameters = null,
        bool $hasSpoiler = false,
        $ephemeralMessageParameters = null,
        $callbackQueryId = null,
    ) {
        if (null !== $replyToMessageId || null !== $allowSendingWithoutReply) {
            @trigger_error(
                'setting $replyToMessageId or $allowSendingWithoutReply is now deprecated use $replyParameters instead',
                E_USER_DEPRECATED
            );

            $replyParameters = new ReplyParameters();
            $replyParameters->map([
                'message_id' => $replyToMessageId,
                'allow_sending_without_reply' => (bool) $allowSendingWithoutReply
            ]);
        }

        return Message::fromResponse($this->call('sendVideo', $this->withEphemeralParams([
            'chat_id' => $chatId,
            'video' => $video,
            'duration' => $duration,
            'caption' => $caption,
            'message_thread_id' => $messageThreadId,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
            'disable_notification' => (bool) $disableNotification,
            'supports_streaming' => (bool) $supportsStreaming,
            'parse_mode' => $parseMode,
            'protect_content' => (bool) $protectContent,
            'thumbnail' => $thumbnail,
            'reply_parameters' => is_null($replyParameters) ? $replyParameters : $replyParameters->toJson(),
            'has_spoiler' => $hasSpoiler,
        ], $ephemeralMessageParameters, $callbackQueryId)));
    }

    /**
     * Use this method to send animation files (GIF or H.264/MPEG-4 AVC video without sound),
     * On success, the sent Message is returned.
     * Bots can currently send animation files of up to 50 MB in size, this limit may be changed in the future.
     *
     * @param int|string $chatId chat_id or @channel_name
     * @param \CURLFile|string $animation
     * @param int|null $duration
     * @param string|null $caption
     * @param int|null $replyToMessageId
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply|null $replyMarkup
     * @param bool $disableNotification
     * @param string|null $parseMode,
     * @param int|null $messageThreadId
     * @param bool|null $protectContent
     * @param bool|null $allowSendingWithoutReply
     * @param \CURLFile|\CURLStringFile|string|null $thumbnail
     * @param ReplyParameters|null $replyParameters Description of the message to reply to.
     * @param bool $hasSpoiler
     * @param EphemeralMessageParameters|int|null $ephemeralMessageParameters For outgoing ephemeral messages, the parameters of the message, or just the unique identifier of the user who will receive it; for group and supergroup chats only.
     * @param string|null $callbackQueryId For outgoing ephemeral messages, identifier of the callback query which triggered the message if any. Ignored when $ephemeralMessageParameters is an EphemeralMessageParameters object.
     *
     * @return Message
     * @throws InvalidArgumentException
     * @throws Exception
     */
    public function sendAnimation(
        $chatId,
        $animation,
        $duration = null,
        $caption = null,
        $replyToMessageId = null,
        $replyMarkup = null,
        $disableNotification = false,
        $parseMode = null,
        $messageThreadId = null,
        $protectContent = null,
        $allowSendingWithoutReply = null,
        $thumbnail = null,
        $replyParameters = null,
        bool $hasSpoiler = false,
        $ephemeralMessageParameters = null,
        $callbackQueryId = null,
    ) {
        if (null !== $replyToMessageId || null !== $allowSendingWithoutReply) {
            @trigger_error(
                'setting $replyToMessageId or $allowSendingWithoutReply is now deprecated use $replyParameters instead',
                E_USER_DEPRECATED
            );

            $replyParameters = new ReplyParameters();
            $replyParameters->map([
                'message_id' => $replyToMessageId,
                'allow_sending_without_reply' => (bool) $allowSendingWithoutReply
            ]);
        }

        return Message::fromResponse($this->call('sendAnimation', $this->withEphemeralParams([
            'chat_id' => $chatId,
            'animation' => $animation,
            'duration' => $duration,
            'caption' => $caption,
            'message_thread_id' => $messageThreadId,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
            'disable_notification' => (bool) $disableNotification,
            'parse_mode' => $parseMode,
            'protect_content' => (bool) $protectContent,
            'thumbnail' => $thumbnail,
            'reply_parameters' => is_null($replyParameters) ? $replyParameters : $replyParameters->toJson(),
            'has_spoiler' => $hasSpoiler,
        ], $ephemeralMessageParameters, $callbackQueryId)));
    }

    /**
     * Use this method to send audio files,
     * if you want Telegram clients to display the file as a playable voice message.
     * For this to work, your audio must be in an .ogg file encoded with OPUS
     * (other formats may be sent as Audio or Document).
     * On success, the sent Message is returned.
     * Bots can currently send voice messages of up to 50 MB in size, this limit may be changed in the future.
     *
     * @param int|string $chatId chat_id or @channel_name
     * @param \CURLFile|string $voice
     * @param string $caption Voice message caption, 0-1024 characters after entities parsing
     * @param int|null $duration
     * @param int|null $replyToMessageId
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply|null $replyMarkup
     * @param bool $disableNotification
     * @param bool $allowSendingWithoutReply Pass True, if the message should be sent even if the specified
     *                                       replied-to message is not found
     * @param string|null $parseMode
     * @param int|null $messageThreadId
     * @param bool|null $protectContent
     * @param ReplyParameters|null $replyParameters Description of the message to reply to.
     * @param EphemeralMessageParameters|int|null $ephemeralMessageParameters For outgoing ephemeral messages, the parameters of the message, or just the unique identifier of the user who will receive it; for group and supergroup chats only.
     * @param string|null $callbackQueryId For outgoing ephemeral messages, identifier of the callback query which triggered the message if any. Ignored when $ephemeralMessageParameters is an EphemeralMessageParameters object.
     *
     * @return Message
     * @throws InvalidArgumentException
     * @throws Exception
     */
    public function sendVoice(
        $chatId,
        $voice,
        $caption = null,
        $duration = null,
        $replyToMessageId = null,
        $replyMarkup = null,
        $disableNotification = false,
        $allowSendingWithoutReply = false,
        $parseMode = null,
        $messageThreadId = null,
        $protectContent = null,
        $replyParameters = null,
        $ephemeralMessageParameters = null,
        $callbackQueryId = null
    ) {
        if (null !== $replyToMessageId || null !== $allowSendingWithoutReply) {
            @trigger_error(
                'setting $replyToMessageId or $allowSendingWithoutReply is now deprecated use $replyParameters instead',
                E_USER_DEPRECATED
            );

            $replyParameters = new ReplyParameters();
            $replyParameters->map([
                'message_id' => $replyToMessageId,
                'allow_sending_without_reply' => (bool) $allowSendingWithoutReply
            ]);
        }

        return Message::fromResponse($this->call('sendVoice', $this->withEphemeralParams([
            'chat_id' => $chatId,
            'voice' => $voice,
            'caption' => $caption,
            'duration' => $duration,
            'message_thread_id' => $messageThreadId,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
            'disable_notification' => (bool) $disableNotification,
            'parse_mode' => $parseMode,
            'protect_content' => (bool) $protectContent,
            'reply_parameters' => is_null($replyParameters) ? $replyParameters : $replyParameters->toJson()
        ], $ephemeralMessageParameters, $callbackQueryId)));
    }

    /**
     * Use this method to forward messages of any kind. Service messages can't be forwarded.
     * On success, the sent Message is returned.
     *
     * @param int|string $chatId Unique identifier for the target chat or username of the target channel (in the format @channelusername)
     * @param int $fromChatId Unique identifier for the chat where the original message was sent (or channel username in the format @channelusername)
     * @param string $messageId Message identifier in the chat specified in from_chat_id
     * @param bool $protectContent Protects the contents of the forwarded message from forwarding and saving
     * @param bool $disableNotification Sends the message silently. Users will receive a notification with no sound.
     * @param int|null $messageThreadId Unique identifier for the target message thread (topic) of the forum; for forum supergroups only
     *
     * @return Message
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function forwardMessage(
        $chatId,
        $fromChatId,
        $messageId,
        $protectContent = false,
        $disableNotification = false,
        $messageThreadId = null
    ) {
        return Message::fromResponse($this->call('forwardMessage', [
            'chat_id' => $chatId,
            'from_chat_id' => $fromChatId,
            'message_id' => $messageId,
            'message_thread_id' => $messageThreadId,
            'protect_content' => $protectContent,
            'disable_notification' => (bool) $disableNotification,
        ]));
    }

    /**
     * Use this method to send audio files,
     * if you want Telegram clients to display them in the music player.
     * Your audio must be in the .mp3 format.
     * On success, the sent Message is returned.
     * Bots can currently send audio files of up to 50 MB in size, this limit may be changed in the future.
     *
     * For backward compatibility, when the fields title and performer are both empty
     * and the mime-type of the file to be sent is not audio/mpeg, the file will be sent as a playable voice message.
     * For this to work, the audio must be in an .ogg file encoded with OPUS.
     * This behavior will be phased out in the future. For sending voice messages, use the sendVoice method instead.
     *
     * @param int|string $chatId chat_id or @channel_name
     * @param \CURLFile|string $audio
     * @param int|null $duration
     * @param string|null $performer
     * @param string|null $title
     * @param int|null $replyToMessageId
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply|null $replyMarkup
     * @param bool $disableNotification
     * @param string|null $parseMode
     * @param bool|null $protectContent
     * @param bool|null $allowSendingWithoutReply
     * @param \CURLFile|\CURLStringFile|string|null $thumbnail
     * @param ReplyParameters|null $replyParameters Description of the message to reply to.
     * @param EphemeralMessageParameters|int|null $ephemeralMessageParameters For outgoing ephemeral messages, the parameters of the message, or just the unique identifier of the user who will receive it; for group and supergroup chats only.
     * @param string|null $callbackQueryId For outgoing ephemeral messages, identifier of the callback query which triggered the message if any. Ignored when $ephemeralMessageParameters is an EphemeralMessageParameters object.
     *
     * @return Message
     * @throws InvalidArgumentException
     * @throws Exception
     * @deprecated since 20th February. Removed backward compatibility from the method sendAudio.
     * Voice messages now must be sent using the method sendVoice.
     * There is no more need to specify a non-empty title or performer while sending the audio by file_id.
     *
     */
    public function sendAudio(
        $chatId,
        $audio,
        $duration = null,
        $performer = null,
        $title = null,
        $replyToMessageId = null,
        $replyMarkup = null,
        $disableNotification = false,
        $parseMode = null,
        $protectContent = null,
        $allowSendingWithoutReply = null,
        $thumbnail = null,
        $replyParameters = null,
        $ephemeralMessageParameters = null,
        $callbackQueryId = null
    ) {
        if (null !== $replyToMessageId || null !== $allowSendingWithoutReply) {
            @trigger_error(
                'setting $replyToMessageId or $allowSendingWithoutReply is now deprecated use $replyParameters instead',
                E_USER_DEPRECATED
            );

            $replyParameters = new ReplyParameters();
            $replyParameters->map([
                'message_id' => $replyToMessageId,
                'allow_sending_without_reply' => (bool) $allowSendingWithoutReply
            ]);
        }

        return Message::fromResponse($this->call('sendAudio', $this->withEphemeralParams([
            'chat_id' => $chatId,
            'audio' => $audio,
            'duration' => $duration,
            'performer' => $performer,
            'title' => $title,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
            'disable_notification' => (bool) $disableNotification,
            'parse_mode' => $parseMode,
            'protect_content' => (bool) $protectContent,
            'thumbnail' => $thumbnail,
            'reply_parameters' => is_null($replyParameters) ? $replyParameters : $replyParameters->toJson()
        ], $ephemeralMessageParameters, $callbackQueryId)));
    }

    /**
     * Use this method to send photos. On success, the sent Message is returned.
     *
     * @param int|string $chatId chat_id or @channel_name
     * @param \CURLFile|string $photo
     * @param string|null $caption
     * @param int|null $replyToMessageId
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply|null $replyMarkup
     * @param bool $disableNotification
     * @param string|null $parseMode
     * @param int|null $messageThreadId
     * @param bool|null $protectContent
     * @param bool|null $allowSendingWithoutReply
     * @param ReplyParameters|null $replyParameters Description of the message to reply to.
     * @param bool|null $hasSpoiler
     * @param bool|null $showCaptionAboveMedia
     * @param EphemeralMessageParameters|int|null $ephemeralMessageParameters For outgoing ephemeral messages, the parameters of the message, or just the unique identifier of the user who will receive it; for group and supergroup chats only.
     * @param string|null $callbackQueryId For outgoing ephemeral messages, identifier of the callback query which triggered the message if any. Ignored when $ephemeralMessageParameters is an EphemeralMessageParameters object.
     *
     * @return Message
     * @throws InvalidArgumentException
     * @throws Exception
     */
    public function sendPhoto(
        $chatId,
        $photo,
        $caption = null,
        $replyToMessageId = null,
        $replyMarkup = null,
        $disableNotification = false,
        $parseMode = null,
        $messageThreadId = null,
        $protectContent = null,
        $allowSendingWithoutReply = null,
        $replyParameters = null,
        ?bool $hasSpoiler = null,
        ?bool $showCaptionAboveMedia = null,
        $ephemeralMessageParameters = null,
        $callbackQueryId = null,
    ) {
        if (null !== $replyToMessageId || null !== $allowSendingWithoutReply) {
            @trigger_error(
                'setting $replyToMessageId or $allowSendingWithoutReply is now deprecated use $replyParameters instead',
                E_USER_DEPRECATED
            );

            $replyParameters = new ReplyParameters();
            $replyParameters->map([
                'message_id' => $replyToMessageId,
                'allow_sending_without_reply' => (bool) $allowSendingWithoutReply
            ]);
        }

        $data = $this->withEphemeralParams([
            'chat_id' => $chatId,
            'photo' => $photo,
            'caption' => $caption,
            'message_thread_id' => $messageThreadId,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
            'disable_notification' => (bool)$disableNotification,
            'parse_mode' => $parseMode,
            'protect_content' => (bool)$protectContent,
            'reply_parameters' => is_null($replyParameters) ? $replyParameters : $replyParameters->toJson()
        ], $ephemeralMessageParameters, $callbackQueryId);

        if ($hasSpoiler !== null) {
            $data['has_spoiler'] = $hasSpoiler;
        }

        if ($showCaptionAboveMedia !== null) {
            $data['show_caption_above_media'] = $showCaptionAboveMedia;
        }

        return Message::fromResponse($this->call('sendPhoto', $data));
    }

    /**
     * Use this method to send general files. On success, the sent Message is returned.
     * Bots can currently send files of any type of up to 50 MB in size, this limit may be changed in the future.
     *
     * @param int|string $chatId chat_id or @channel_name
     * @param \CURLFile|\CURLStringFile|string $document
     * @param string|null $caption
     * @param int|null $replyToMessageId
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply|null $replyMarkup
     * @param bool $disableNotification
     * @param string|null $parseMode
     * @param int|null $messageThreadId
     * @param bool|null $protectContent
     * @param bool|null $allowSendingWithoutReply
     * @param \CURLFile|\CURLStringFile|string|null $thumbnail
     * @param ReplyParameters|null $replyParameters Description of the message to reply to.
     * @param EphemeralMessageParameters|int|null $ephemeralMessageParameters For outgoing ephemeral messages, the parameters of the message, or just the unique identifier of the user who will receive it; for group and supergroup chats only.
     * @param string|null $callbackQueryId For outgoing ephemeral messages, identifier of the callback query which triggered the message if any. Ignored when $ephemeralMessageParameters is an EphemeralMessageParameters object.
     *
     * @return Message
     * @throws InvalidArgumentException
     * @throws Exception
     */
    public function sendDocument(
        $chatId,
        $document,
        $caption = null,
        $replyToMessageId = null,
        $replyMarkup = null,
        $disableNotification = false,
        $parseMode = null,
        $messageThreadId = null,
        $protectContent = null,
        $allowSendingWithoutReply = null,
        $thumbnail = null,
        $replyParameters = null,
        $ephemeralMessageParameters = null,
        $callbackQueryId = null
    ) {
        if (null !== $replyToMessageId || null !== $allowSendingWithoutReply) {
            @trigger_error(
                'setting $replyToMessageId or $allowSendingWithoutReply is now deprecated use $replyParameters instead',
                E_USER_DEPRECATED
            );

            $replyParameters = new ReplyParameters();
            $replyParameters->map([
                'message_id' => $replyToMessageId,
                'allow_sending_without_reply' => (bool) $allowSendingWithoutReply
            ]);
        }

        return Message::fromResponse($this->call('sendDocument', $this->withEphemeralParams([
            'chat_id' => $chatId,
            'document' => $document,
            'caption' => $caption,
            'message_thread_id' => $messageThreadId,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
            'disable_notification' => (bool) $disableNotification,
            'parse_mode' => $parseMode,
            'protect_content' => (bool) $protectContent,
            'thumbnail' => $thumbnail,
            'reply_parameters' => is_null($replyParameters) ? $replyParameters : $replyParameters->toJson()
        ], $ephemeralMessageParameters, $callbackQueryId)));
    }

    /**
     * Use this method to get basic info about a file and prepare it for downloading.
     * For the moment, bots can download files of up to 20MB in size.
     * On success, a File object is returned.
     * The file can then be downloaded via the link https://api.telegram.org/file/bot<token>/<file_path>,
     * where <file_path> is taken from the response.
     * It is guaranteed that the link will be valid for at least 1 hour.
     * When the link expires, a new one can be requested by calling getFile again.
     *
     * @param string $fileId
     *
     * @return File
     * @throws InvalidArgumentException
     * @throws Exception
     */
    public function getFile($fileId)
    {
        return File::fromResponse($this->call('getFile', ['file_id' => $fileId]));
    }

    /**
     * Use this method to send answers to an inline query. On success, True is returned.
     * No more than 50 results per query are allowed.
     *
     * @param string $inlineQueryId
     * @param AbstractInlineQueryResult[] $results
     * @param int $cacheTime
     * @param bool $isPersonal
     * @param string $nextOffset
     * @param string $switchPmText
     * @param string $switchPmParameter
     *
     * @return mixed
     * @throws Exception
     */
    public function answerInlineQuery(
        $inlineQueryId,
        $results,
        $cacheTime = 300,
        $isPersonal = false,
        $nextOffset = '',
        $switchPmText = null,
        $switchPmParameter = null
    ) {
        $results = array_map(
            /**
             * @param AbstractInlineQueryResult $item
             * @return array
             */
            function ($item) {
                /** @var array $array */
                $array = $item->toJson(true);

                return $array;
            },
            $results
        );

        return $this->call('answerInlineQuery', [
            'inline_query_id' => $inlineQueryId,
            'results' => json_encode($results),
            'cache_time' => $cacheTime,
            'is_personal' => $isPersonal,
            'next_offset' => $nextOffset,
            'switch_pm_text' => $switchPmText,
            'switch_pm_parameter' => $switchPmParameter,
        ]);
    }

    /**
     * Use this method to kick a user from a group or a supergroup.
     * In the case of supergroups, the user will not be able to return to the group
     * on their own using invite links, etc., unless unbanned first.
     * The bot must be an administrator in the group for this to work. Returns True on success.
     *
     * @param int|string $chatId Unique identifier for the target group
     *                           or username of the target supergroup (in the format @supergroupusername)
     * @param int $userId Unique identifier of the target user
     * @param null|int $untilDate Date when the user will be unbanned, unix time.
     *                            If user is banned for more than 366 days or less than 30 seconds from the current time
     *                            they are considered to be banned forever
     *
     * @return bool
     * @throws Exception
     */
    public function kickChatMember($chatId, $userId, $untilDate = null)
    {
        @trigger_error(sprintf('Method "%s::%s" is deprecated. Use "banChatMember"', __CLASS__, __METHOD__), \E_USER_DEPRECATED);

        return $this->call('kickChatMember', [
            'chat_id' => $chatId,
            'user_id' => $userId,
            'until_date' => $untilDate
        ]);
    }

    /**
     * Use this method to ban a user in a group, a supergroup or a channel. In the case of supergroups and channels,
     * the user will not be able to return to the chat on their own using invite links, etc., unless unbanned first.
     * The bot must be an administrator in the chat for this to work and must have the appropriate administrator rights.
     * Returns True on success.
     *
     * @param int|string $chatId Unique identifier for the target group or username of the
     *                           target supergroup or channel (in the format @channelusername)
     * @param int $userId Unique identifier of the target user
     * @param null|int $untilDate Date when the user will be unbanned, unix time.
     *                            If user is banned for more than 366 days or less than 30 seconds from the current time they are considered to be banned forever.
     *                            Applied for supergroups and channels only.
     * @param bool|null $revokeMessages Pass True to delete all messages from the chat for the user that is being removed.
     *                                  If False, the user will be able to see messages in the group that were sent before the user was removed.
     *                                  Always True for supergroups and channels.
     *
     * @return bool
     * @throws Exception
     */
    public function banChatMember($chatId, $userId, $untilDate = null, $revokeMessages = null)
    {
        return $this->call('banChatMember', [
            'chat_id' => $chatId,
            'user_id' => $userId,
            'until_date' => $untilDate,
            'revoke_messages' => $revokeMessages,
        ]);
    }

    /**
     * Use this method to unban a previously kicked user in a supergroup.
     * The user will not return to the group automatically, but will be able to join via link, etc.
     * The bot must be an administrator in the group for this to work. Returns True on success.
     *
     * @param int|string $chatId Unique identifier for the target group
     *                           or username of the target supergroup (in the format @supergroupusername)
     * @param int $userId Unique identifier of the target user
     *
     * @return bool
     * @throws Exception
     */
    public function unbanChatMember($chatId, $userId)
    {
        return $this->call('unbanChatMember', [
            'chat_id' => $chatId,
            'user_id' => $userId,
        ]);
    }

    /**
     * Use this method to send answers to callback queries sent from inline keyboards.
     * The answer will be displayed to the user as a notification at the top of the chat screen or as an alert.
     *
     * @param string $callbackQueryId
     * @param string|null $text
     * @param bool $showAlert
     * @param string|null $url
     * @param int $cacheTime
     *
     * @return bool
     * @throws Exception
     */
    public function answerCallbackQuery($callbackQueryId, $text = null, $showAlert = false, $url = null, $cacheTime = 0)
    {
        return $this->call('answerCallbackQuery', [
            'callback_query_id' => $callbackQueryId,
            'text' => $text,
            'show_alert' => (bool) $showAlert,
            'url' => $url,
            'cache_time' => $cacheTime
        ]);
    }

    /**
     * Use this method to change the list of the bot's commands. Returns True on success.
     *
     * @param ArrayOfBotCommand|BotCommand[] $commands
     * @param string|null $scope
     * @param string|null $languageCode
     *
     * @return mixed
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function setMyCommands($commands, $scope = null, $languageCode = null)
    {
        if (!$commands instanceof ArrayOfBotCommand) {
            @trigger_error(sprintf('Passing array of BotCommand to "%s::%s" is deprecated. Use %s', __CLASS__, __METHOD__, ArrayOfBotCommand::class), \E_USER_DEPRECATED);
            $commands = new ArrayOfBotCommand($commands);
        }

        return $this->call('setMyCommands', [
            'commands' => $commands->toJson(),
            'scope' => $scope,
            'language_code' => $languageCode,
        ]);
    }

    /**
     * Use this method to get the current list of the bot's commands. Requires no parameters.
     * Returns Array of BotCommand on success.
     *
     * @return ArrayOfBotCommand
     *
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function getMyCommands()
    {
        return ArrayOfBotCommand::fromResponse($this->call('getMyCommands'));
    }

    /**
     * Changes the profile photo of the bot. Returns True on success.
     *
     * Profile photos can't be reused and can only be uploaded as a new file: reference it from $photo with
     * "attach://<name>" and pass the ["<name>" => new \CURLFile(...)] pair in $attachments.
     *
     * @param InputProfilePhoto $photo The new profile photo to set
     * @param array<string, \CURLFile|\CURLStringFile> $attachments Files to upload, keyed by the name used
     *                                                              in the "attach://<name>" reference
     *
     * @return bool
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function setMyProfilePhoto(InputProfilePhoto $photo, $attachments = [])
    {
        return $this->call('setMyProfilePhoto', [
            'photo' => $photo->toJson(),
        ] + $attachments);
    }

    /**
     * Removes the profile photo of the bot. Requires no parameters. Returns True on success.
     *
     * @return bool
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function removeMyProfilePhoto()
    {
        return $this->call('removeMyProfilePhoto');
    }

    /**
     * Use this method to change the settings of the bot. Settings that aren't specified (left null) remain
     * unchanged. Returns True on success.
     *
     * Every parameter is optional, so named arguments are the most convenient way to call it:
     * $bot->setMySettings(canJoinGroups: false, callbackQueryMode: 'auto');
     *
     * @param bool|null $supportsInlineQueries Pass True to enable inline mode for the bot or False to disable it
     * @param string|null $inlineQueryPlaceholder New placeholder for inline queries, which is shown in the input
     *                                            field after the bot's username. Pass an empty string to use
     *                                            the default placeholder.
     * @param bool|null $needsInlineQueryLocation Pass True to request the location of the user with every inline
     *                                            query to the bot or False to stop requesting it
     * @param int|null $inlineFeedbackShareDenominator Denominator of the share of chosen inline results received
     *                                                 by the bot; the bot receives 1 out of
     *                                                 inline_feedback_share_denominator chosen results. Must be one
     *                                                 of 1, 10, 100, or 1000. Pass 0 to stop receiving chosen
     *                                                 inline results.
     * @param bool|null $canJoinGroups Pass True to allow adding the bot to groups or False to disallow it
     * @param bool|null $canReadAllGroupMessages Pass True to disable privacy mode for the bot or False to enable it
     * @param bool|null $canConnectToBusiness Pass True to allow connecting the bot to user accounts to manage them
     *                                        or False to disallow it
     * @param bool|null $canManageBots Pass True to allow creating other bots that will be controlled by the bot
     *                                 or False to disallow it
     * @param bool|null $supportsGuestQueries Pass True to allow guest queries to the bot from chats it isn't
     *                                        a member of or False to disallow them
     * @param bool|null $supportsJoinRequestQueries Pass True to allow assigning the bot to process join request
     *                                              queries or False to disallow it
     * @param bool|null $hasTopicsEnabled Pass True to enable forum topic mode in private chats with the bot
     *                                    or False to disable it
     * @param bool|null $allowsUsersToCreateTopics Pass True to allow users to create and delete topics in private
     *                                             chats with the bot or False to disallow it
     * @param bool|null $hasTopicSidebar Pass True to show topics in private chats with the bot in a sidebar
     *                                   or False to stop showing them in a sidebar
     * @param bool|null $canCommunicateWithBots Pass True to allow the bot to communicate with other bots in groups,
     *                                          private chats, and through business accounts or False to disallow it
     * @param string|null $callbackQueryMode Mode in which the bot receives callback queries from buttons in
     *                                       messages sent by the bot. Must be one of "default" (the field message
     *                                       is always used), "auto" (the field inline_message_id is used instead of
     *                                       the field message if the message is inaccessible to the bot), or
     *                                       "inline" (the field inline_message_id is always used).
     *
     * @return bool
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function setMySettings(
        $supportsInlineQueries = null,
        $inlineQueryPlaceholder = null,
        $needsInlineQueryLocation = null,
        $inlineFeedbackShareDenominator = null,
        $canJoinGroups = null,
        $canReadAllGroupMessages = null,
        $canConnectToBusiness = null,
        $canManageBots = null,
        $supportsGuestQueries = null,
        $supportsJoinRequestQueries = null,
        $hasTopicsEnabled = null,
        $allowsUsersToCreateTopics = null,
        $hasTopicSidebar = null,
        $canCommunicateWithBots = null,
        $callbackQueryMode = null
    ) {
        // Unset (null) settings are dropped by call(), so they stay unchanged. False is spelled out: a bare false
        // would be sent as an empty value (or dropped by some clients), which reads as "not specified".
        return $this->call('setMySettings', array_map(
            static fn (mixed $value): mixed => is_bool($value) ? ($value ? 'true' : 'false') : $value,
            [
                'supports_inline_queries' => $supportsInlineQueries,
                'inline_query_placeholder' => $inlineQueryPlaceholder,
                'needs_inline_query_location' => $needsInlineQueryLocation,
                'inline_feedback_share_denominator' => $inlineFeedbackShareDenominator,
                'can_join_groups' => $canJoinGroups,
                'can_read_all_group_messages' => $canReadAllGroupMessages,
                'can_connect_to_business' => $canConnectToBusiness,
                'can_manage_bots' => $canManageBots,
                'supports_guest_queries' => $supportsGuestQueries,
                'supports_join_request_queries' => $supportsJoinRequestQueries,
                'has_topics_enabled' => $hasTopicsEnabled,
                'allows_users_to_create_topics' => $allowsUsersToCreateTopics,
                'has_topic_sidebar' => $hasTopicSidebar,
                'can_communicate_with_bots' => $canCommunicateWithBots,
                'callback_query_mode' => $callbackQueryMode,
            ]
        ));
    }

    /**
     * Use this method to edit text messages sent by the bot or via the bot
     * On success, if the edited message is not an inline message, the edited Message is returned, otherwise True is returned.
     *
     * @param int|string $chatId
     * @param int $messageId
     * @param string $text
     * @param string $inlineMessageId
     * @param string|null $parseMode
     * @param bool $disablePreview
     * @param InlineKeyboardMarkup|null $replyMarkup
     * @param LinkPreviewOptions|null $linkPreviewOptions Link preview generation options for the message.
     * @param InputRichMessage|null $richMessage New rich content of the message; required if $text isn't specified.
     *                                           Direct upload of new files and explicit upload of files by a URL
     *                                           isn't supported here.
     * @param string|null $businessConnectionId Unique identifier of the business connection on behalf of which
     *                                          the message to be edited was sent
     *
     * @return Message|true
     * @throws Exception
     */
    public function editMessageText(
        $chatId,
        $messageId,
        $text,
        $parseMode = null,
        $disablePreview = false,
        $replyMarkup = null,
        $inlineMessageId = null,
        $linkPreviewOptions = null,
        $richMessage = null,
        $businessConnectionId = null
    ) {
        if (null === $linkPreviewOptions && false !== $disablePreview) {
            @trigger_error('setting $disablePreview is now deprecated use $linkPreviewOptions instead', E_USER_DEPRECATED);

            $linkPreviewOptions = new LinkPreviewOptions();
            $linkPreviewOptions->map([
                'is_disabled' => $disablePreview
            ]);
        }

        if (null !== $richMessage) {
            $richMessage->assertValid();
        }

        $response = $this->call('editMessageText', [
            'business_connection_id' => $businessConnectionId,
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'text' => $text,
            'inline_message_id' => $inlineMessageId,
            'parse_mode' => $parseMode,
            'disable_web_page_preview' => $disablePreview,
            'link_preview_options' => is_null($linkPreviewOptions) ? $linkPreviewOptions : $linkPreviewOptions->toJson(),
            'rich_message' => is_null($richMessage) ? $richMessage : $richMessage->toJson(),
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
        ]);
        if ($response === true) {
            return true;
        }

        return Message::fromResponse($response);
    }

    /**
     * Use this method to edit text messages sent by the bot or via the bot
     * On success, if the edited message is not an inline message, the edited Message is returned, otherwise True is returned.
     *
     * @param int|string $chatId
     * @param int $messageId
     * @param string|null $caption
     * @param InlineKeyboardMarkup|null $replyMarkup
     * @param string $inlineMessageId
     * @param string|null $parseMode
     *
     * @return Message|true
     * @throws InvalidArgumentException
     * @throws Exception
     */
    public function editMessageCaption(
        $chatId,
        $messageId,
        $caption = null,
        $replyMarkup = null,
        $inlineMessageId = null,
        $parseMode = null
    ) {
        $response = $this->call('editMessageCaption', [
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'inline_message_id' => $inlineMessageId,
            'caption' => $caption,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
            'parse_mode' => $parseMode
        ]);
        if ($response === true) {
            return true;
        }

        return Message::fromResponse($response);
    }

    /**
     * Use this method to edit animation, audio, document, photo, or video messages.
     * If a message is a part of a message album, then it can be edited only to a photo or a video.
     * Otherwise, message type can be changed arbitrarily.
     * When inline message is edited, new file can't be uploaded.
     * Use previously uploaded file via its file_id or specify a URL.
     * On success, if the edited message was sent by the bot, the edited Message is returned, otherwise True is returned
     *
     * @param string $chatId
     * @param string $messageId
     * @param InputMedia $media
     * @param string|null $inlineMessageId
     * @param InlineKeyboardMarkup|null $replyMarkup
     * @param array<string, \CURLFile|\CURLStringFile> $attachments Attachments to use in attach://<attachment>
     *
     * @return Message|true
     *
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function editMessageMedia(
        $chatId,
        $messageId,
        InputMedia $media,
        $inlineMessageId = null,
        $replyMarkup = null,
        $attachments = []
    ) {
        $response = $this->call('editMessageMedia', [
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'inline_message_id' => $inlineMessageId,
            'media' => $media->toJson(),
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
        ] + $attachments);
        if ($response === true) {
            return true;
        }

        return Message::fromResponse($response);
    }

    /**
     * Use this method to edit only the reply markup of messages sent by the bot or via the bot
     * On success, if the edited message is not an inline message, the edited Message is returned, otherwise True is returned.
     *
     * @param int|string $chatId
     * @param int $messageId
     * @param InlineKeyboardMarkup|null $replyMarkup
     * @param string $inlineMessageId
     *
     * @return Message|true
     * @throws Exception
     */
    public function editMessageReplyMarkup(
        $chatId,
        $messageId,
        $replyMarkup = null,
        $inlineMessageId = null
    ) {
        $response = $this->call('editMessageReplyMarkup', [
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'inline_message_id' => $inlineMessageId,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
        ]);
        if ($response === true) {
            return true;
        }

        return Message::fromResponse($response);
    }

    /**
     * Use this method to delete a message, including service messages, with the following limitations:
     *  - A message can only be deleted if it was sent less than 48 hours ago.
     *  - Bots can delete outgoing messages in groups and supergroups.
     *  - Bots granted can_post_messages permissions can delete outgoing messages in channels.
     *  - If the bot is an administrator of a group, it can delete any message there.
     *  - If the bot has can_delete_messages permission in a supergroup or a channel, it can delete any message there.
     *
     * @param int|string $chatId
     * @param int $messageId
     *
     * @return bool
     * @throws Exception
     */
    public function deleteMessage($chatId, $messageId)
    {
        return $this->call('deleteMessage', [
            'chat_id' => $chatId,
            'message_id' => $messageId,
        ]);
    }

    /**
     * Serializes a list of message entities for a request.
     *
     * @param MessageEntity[]|array[]|null $entities
     *
     * @return string|null
     */
    protected function encodeMessageEntities($entities)
    {
        if (is_null($entities)) {
            return null;
        }

        return json_encode(array_map(
            /**
             * @param MessageEntity|array $entity
             * @return array|string
             */
            function ($entity) {
                return $entity instanceof MessageEntity ? $entity->toJson(true) : $entity;
            },
            $entities
        ));
    }

    /**
     * Use this method to edit an ephemeral text message.
     * Note that it is not guaranteed that the user will receive the message edit event,
     * especially if they are offline.
     * On success, True is returned.
     *
     * @param int|string $chatId Unique identifier for the target chat or username of the target supergroup in the format @username
     * @param int $receiverUserId Identifier of the user who received the message
     * @param int $ephemeralMessageId Identifier of the ephemeral message to edit
     * @param string $text New text of the message, 1-4096 characters after entity parsing
     * @param string|null $parseMode Mode for parsing entities in the message text
     * @param MessageEntity[]|null $entities A list of special entities that appear in message text, which can be specified instead of parse_mode
     * @param LinkPreviewOptions|null $linkPreviewOptions Link preview generation options for the message
     * @param InlineKeyboardMarkup|null $replyMarkup
     * @param InputRichMessage|null $richMessage New rich content of the message; required if $text isn't specified
     *
     * @return bool
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function editEphemeralMessageText(
        $chatId,
        $receiverUserId,
        $ephemeralMessageId,
        $text = null,
        $parseMode = null,
        $entities = null,
        $linkPreviewOptions = null,
        $replyMarkup = null,
        $richMessage = null
    ) {
        if (null !== $richMessage) {
            $richMessage->assertValid();
        }

        return $this->call('editEphemeralMessageText', [
            'chat_id' => $chatId,
            'receiver_user_id' => $receiverUserId,
            'ephemeral_message_id' => $ephemeralMessageId,
            'text' => $text,
            'parse_mode' => $parseMode,
            'entities' => $this->encodeMessageEntities($entities),
            'rich_message' => is_null($richMessage) ? $richMessage : $richMessage->toJson(),
            'link_preview_options' => is_null($linkPreviewOptions) ? $linkPreviewOptions : $linkPreviewOptions->toJson(),
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
        ]);
    }

    /**
     * Use this method to edit the media of an ephemeral message.
     * Note that it is not guaranteed that the user will receive the message edit event,
     * especially if they are offline.
     * On success, True is returned.
     *
     * Since Bot API 10.3 a new file can be uploaded: reference it from $media with "attach://<name>" and pass
     * the ["<name>" => new \CURLFile(...)] pair in $attachments.
     *
     * @param int|string $chatId Unique identifier for the target chat or username of the target supergroup in the format @username
     * @param int $receiverUserId Identifier of the user who received the message
     * @param int $ephemeralMessageId Identifier of the ephemeral message to edit
     * @param InputMedia $media The new media content of the message
     * @param InlineKeyboardMarkup|null $replyMarkup
     * @param array $attachments Files to upload, keyed by the name used in the "attach://<name>" reference
     *
     * @return bool
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function editEphemeralMessageMedia(
        $chatId,
        $receiverUserId,
        $ephemeralMessageId,
        InputMedia $media,
        $replyMarkup = null,
        $attachments = []
    ) {
        return $this->call('editEphemeralMessageMedia', [
            'chat_id' => $chatId,
            'receiver_user_id' => $receiverUserId,
            'ephemeral_message_id' => $ephemeralMessageId,
            'media' => $media->toJson(),
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
        ] + $attachments);
    }

    /**
     * Use this method to edit the caption of an ephemeral message.
     * Note that it is not guaranteed that the user will receive the message edit event,
     * especially if they are offline.
     * On success, True is returned.
     *
     * @param int|string $chatId Unique identifier for the target chat or username of the target supergroup in the format @username
     * @param int $receiverUserId Identifier of the user who received the message
     * @param int $ephemeralMessageId Identifier of the ephemeral message to edit
     * @param string|null $caption New caption of the message, 0-1024 characters after entities parsing
     * @param string|null $parseMode Mode for parsing entities in the message caption
     * @param MessageEntity[]|null $captionEntities A list of special entities that appear in the caption, which can be specified instead of parse_mode
     * @param InlineKeyboardMarkup|null $replyMarkup
     * @param bool|null $showCaptionAboveMedia Pass True if the caption must be shown above the message media;
     *                                         supported only for animation, photo and video messages
     *
     * @return bool
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function editEphemeralMessageCaption(
        $chatId,
        $receiverUserId,
        $ephemeralMessageId,
        $caption = null,
        $parseMode = null,
        $captionEntities = null,
        $replyMarkup = null,
        $showCaptionAboveMedia = null
    ) {
        return $this->call('editEphemeralMessageCaption', [
            'chat_id' => $chatId,
            'receiver_user_id' => $receiverUserId,
            'ephemeral_message_id' => $ephemeralMessageId,
            'caption' => $caption,
            'parse_mode' => $parseMode,
            'caption_entities' => $this->encodeMessageEntities($captionEntities),
            'show_caption_above_media' => $showCaptionAboveMedia,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
        ]);
    }

    /**
     * Use this method to edit only the reply markup of an ephemeral message.
     * Note that it is not guaranteed that the user will receive the message edit event,
     * especially if they are offline.
     * On success, True is returned.
     *
     * @param int|string $chatId Unique identifier for the target chat or username of the target supergroup in the format @username
     * @param int $receiverUserId Identifier of the user who received the message
     * @param int $ephemeralMessageId Identifier of the ephemeral message to edit
     * @param InlineKeyboardMarkup|null $replyMarkup
     *
     * @return bool
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function editEphemeralMessageReplyMarkup(
        $chatId,
        $receiverUserId,
        $ephemeralMessageId,
        $replyMarkup = null
    ) {
        return $this->call('editEphemeralMessageReplyMarkup', [
            'chat_id' => $chatId,
            'receiver_user_id' => $receiverUserId,
            'ephemeral_message_id' => $ephemeralMessageId,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
        ]);
    }

    /**
     * Use this method to delete an ephemeral message.
     * Note that it is not guaranteed that the user will receive the message deletion event,
     * especially if they are offline.
     * Returns True on success.
     *
     * @param int|string $chatId Unique identifier for the target chat or username of the target supergroup in the format @username
     * @param int $receiverUserId Identifier of the user who received the message
     * @param int $ephemeralMessageId Identifier of the ephemeral message to delete
     *
     * @return bool
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function deleteEphemeralMessage($chatId, $receiverUserId, $ephemeralMessageId)
    {
        return $this->call('deleteEphemeralMessage', [
            'chat_id' => $chatId,
            'receiver_user_id' => $receiverUserId,
            'ephemeral_message_id' => $ephemeralMessageId,
        ]);
    }

    /**
     * Use this method to send invoices. On success, the sent Message is returned.
     *
     * @param int|string $chatId
     * @param string $title
     * @param string $description
     * @param string $payload
     * @param string $providerToken
     * @param string $startParameter
     * @param string $currency
     * @param array $prices
     * @param bool $isFlexible
     * @param string|null $photoUrl
     * @param int|null $photoSize
     * @param int|null $photoWidth
     * @param int|null $photoHeight
     * @param bool $needName
     * @param bool $needPhoneNumber
     * @param bool $needEmail
     * @param bool $needShippingAddress
     * @param int|null $replyToMessageId
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply|null $replyMarkup
     * @param bool $disableNotification
     * @param string|null $providerData
     * @param bool $sendPhoneNumberToProvider
     * @param bool $sendEmailToProvider
     * @param int|null $messageThreadId
     * @param bool|null $protectContent
     * @param bool|null $allowSendingWithoutReply
     * @param ReplyParameters|null $replyParameters Description of the message to reply to.
     *
     * @return Message
     * @throws Exception
     */
    public function sendInvoice(
        $chatId,
        $title,
        $description,
        $payload,
        $providerToken,
        $startParameter,
        $currency,
        $prices,
        $isFlexible = false,
        $photoUrl = null,
        $photoSize = null,
        $photoWidth = null,
        $photoHeight = null,
        $needName = false,
        $needPhoneNumber = false,
        $needEmail = false,
        $needShippingAddress = false,
        $replyToMessageId = null,
        $replyMarkup = null,
        $disableNotification = false,
        $providerData = null,
        $sendPhoneNumberToProvider = false,
        $sendEmailToProvider = false,
        $messageThreadId = null,
        $protectContent = null,
        $allowSendingWithoutReply = null,
        $replyParameters = null,
        $maxTipAmount = null,
        $suggestedTipAmounts = null,
    ) {
        if (null !== $replyToMessageId || null !== $allowSendingWithoutReply) {
            @trigger_error(
                'setting $replyToMessageId or $allowSendingWithoutReply is now deprecated use $replyParameters instead',
                E_USER_DEPRECATED
            );

            $replyParameters = new ReplyParameters();
            $replyParameters->map([
                'message_id' => $replyToMessageId,
                'allow_sending_without_reply' => (bool) $allowSendingWithoutReply
            ]);
        }

        $data = [
            'chat_id' => $chatId,
            'title' => $title,
            'description' => $description,
            'payload' => $payload,
            'provider_token' => $providerToken,
            'start_parameter' => $startParameter,
            'currency' => $currency,
            'prices' => json_encode($prices),
            'is_flexible' => $isFlexible,
            'photo_url' => $photoUrl,
            'photo_size' => $photoSize,
            'photo_width' => $photoWidth,
            'photo_height' => $photoHeight,
            'need_name' => $needName,
            'need_phone_number' => $needPhoneNumber,
            'need_email' => $needEmail,
            'need_shipping_address' => $needShippingAddress,
            'message_thread_id' => $messageThreadId,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
            'disable_notification' => (bool)$disableNotification,
            'provider_data' => $providerData,
            'send_phone_number_to_provider' => (bool)$sendPhoneNumberToProvider,
            'send_email_to_provider' => (bool)$sendEmailToProvider,
            'protect_content' => (bool)$protectContent,
            'reply_parameters' => is_null($replyParameters) ? $replyParameters : $replyParameters->toJson()
        ];

        if ($maxTipAmount !== null) {
            $data['max_tip_amount'] = $maxTipAmount;
        }
        if ($suggestedTipAmounts !== null) {
            $data['suggested_tip_amounts'] = json_encode($suggestedTipAmounts);
        }

        return Message::fromResponse($this->call('sendInvoice', $data));
    }

    /**
     * If you sent an invoice requesting a shipping address and the parameter is_flexible was specified, the Bot API
     * will send an Update with a shipping_query field to the bot. Use this method to reply to shipping queries.
     * On success, True is returned.
     *
     * @param string $shippingQueryId
     * @param bool $ok
     * @param array $shippingOptions
     * @param null|string $errorMessage
     *
     * @return bool
     * @throws Exception
     */
    public function answerShippingQuery($shippingQueryId, $ok = true, $shippingOptions = [], $errorMessage = null)
    {
        return $this->call('answerShippingQuery', [
            'shipping_query_id' => $shippingQueryId,
            'ok' => (bool) $ok,
            'shipping_options' => json_encode($shippingOptions),
            'error_message' => $errorMessage
        ]);
    }

    /**
     * Use this method to respond to such pre-checkout queries. On success, True is returned.
     * Note: The Bot API must receive an answer within 10 seconds after the pre-checkout query was sent.
     *
     * @param string $preCheckoutQueryId
     * @param bool $ok
     * @param null|string $errorMessage
     *
     * @return bool
     * @throws Exception
     */
    public function answerPreCheckoutQuery($preCheckoutQueryId, $ok = true, $errorMessage = null)
    {
        return $this->call('answerPreCheckoutQuery', [
            'pre_checkout_query_id' => $preCheckoutQueryId,
            'ok' => (bool) $ok,
            'error_message' => $errorMessage
        ]);
    }

    /**
     * Use this method to restrict a user in a supergroup.
     * The bot must be an administrator in the supergroup for this to work and must have the appropriate admin rights.
     * Pass True for all boolean parameters to lift restrictions from a user.
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target supergroup
     *                           (in the format @supergroupusername)
     * @param int $userId Unique identifier of the target user
     * @param null|integer $untilDate Date when restrictions will be lifted for the user, unix time.
     *                                If user is restricted for more than 366 days or less than 30 seconds from the current time,
     *                                they are considered to be restricted forever
     * @param bool $canSendMessages Pass True, if the user can send text messages, contacts, locations and venues
     * @param bool $canSendMediaMessages No Pass True, if the user can send audios, documents, photos, videos,
     *                                   video notes and voice notes, implies can_send_messages
     * @param bool $canSendOtherMessages Pass True, if the user can send animations, games, stickers and
     *                                   use inline bots, implies can_send_media_messages
     * @param bool $canAddWebPagePreviews Pass True, if the user may add web page previews to their messages,
     *                                    implies can_send_media_messages
     *
     * @return bool
     * @throws Exception
     */
    public function restrictChatMember(
        $chatId,
        $userId,
        $untilDate = null,
        $canSendMessages = false,
        $canSendMediaMessages = false,
        $canSendOtherMessages = false,
        $canAddWebPagePreviews = false
    ) {
        return $this->call('restrictChatMember', [
            'chat_id' => $chatId,
            'user_id' => $userId,
            'until_date' => $untilDate,
            'can_send_messages' => $canSendMessages,
            'can_send_media_messages' => $canSendMediaMessages,
            'can_send_other_messages' => $canSendOtherMessages,
            'can_add_web_page_previews' => $canAddWebPagePreviews
        ]);
    }

    /**
     * Use this method to promote or demote a user in a supergroup or a channel.
     * The bot must be an administrator in the chat for this to work and must have the appropriate admin rights.
     * Pass False for all boolean parameters to demote a user.
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target supergroup
     *                           (in the format @supergroupusername)
     * @param int $userId Unique identifier of the target user
     * @param bool $canChangeInfo Pass True, if the administrator can change chat title, photo and other settings
     * @param bool $canPostMessages Pass True, if the administrator can create channel posts, channels only
     * @param bool $canEditMessages Pass True, if the administrator can edit messages of other users, channels only
     * @param bool $canDeleteMessages Pass True, if the administrator can delete messages of other users
     * @param bool $canInviteUsers Pass True, if the administrator can invite new users to the chat
     * @param bool $canRestrictMembers Pass True, if the administrator can restrict, ban or unban chat members
     * @param bool $canPinMessages Pass True, if the administrator can pin messages, supergroups only
     * @param bool $canPromoteMembers Pass True, if the administrator can add new administrators with a subset of his
     *                                own privileges or demote administrators that he has promoted,directly or
     *                                indirectly (promoted by administrators that were appointed by him)
     * @param bool $canManageTopics Pass True if the user is allowed to create, rename, close, and reopen forum topics, supergroups only
     * @param bool $isAnonymous Pass True if the administrator's presence in the chat is hidden
     * @param bool|null $canSendWelcomeMessages Pass True if the administrator can send welcome messages on behalf of the bot
     * @return bool
     *
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function promoteChatMember(
        $chatId,
        $userId,
        $canChangeInfo = true,
        $canPostMessages = true,
        $canEditMessages = true,
        $canDeleteMessages = true,
        $canInviteUsers = true,
        $canRestrictMembers = true,
        $canPinMessages = true,
        $canPromoteMembers = true,
        $canManageTopics = true,
        $isAnonymous = false,
        $canSendWelcomeMessages = null
    ) {
        return $this->call('promoteChatMember', [
            'chat_id' => $chatId,
            'user_id' => $userId,
            'is_anonymous' => $isAnonymous,
            'can_change_info' => $canChangeInfo,
            'can_post_messages' => $canPostMessages,
            'can_edit_messages' => $canEditMessages,
            'can_delete_messages' => $canDeleteMessages,
            'can_invite_users' => $canInviteUsers,
            'can_restrict_members' => $canRestrictMembers,
            'can_pin_messages' => $canPinMessages,
            'can_promote_members' => $canPromoteMembers,
            'can_manage_topics' => $canManageTopics,
            'can_send_welcome_messages' => $canSendWelcomeMessages
        ]);
    }

    /**
     * Use this method to export an invite link to a supergroup or a channel.
     * The bot must be an administrator in the chat for this to work and must have the appropriate admin rights.
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target channel
     *                           (in the format @channelusername)
     * @return string
     * @throws Exception
     */
    public function exportChatInviteLink($chatId)
    {
        return $this->call('exportChatInviteLink', [
            'chat_id' => $chatId
        ]);
    }

    /**
     * Use this method to create an additional invite link for a chat. The bot must be an administrator in the chat
     * for this to work and must have the appropriate administrator rights.
     * The link can be revoked using the method revokeChatInviteLink.
     * Returns the new invite link as ChatInviteLink object.
     *
     * @param int|string $chatId Unique identifier for the target chat or
     *                           username of the target channel (in the format @channelusername)
     * @param string|null $name Invite link name; 0-32 characters
     * @param int|null $expireDate Point in time (Unix timestamp) when the link will expire
     * @param int|null $memberLimit The maximum number of users that can be members of the chat simultaneously
     *                              after joining the chat via this invite link; 1-99999
     * @param bool|null $createsJoinRequest True, if users joining the chat via the link need to be approved by chat administrators.
     *                                      If True, member_limit can't be specified
     * @return ChatInviteLink
     * @throws Exception
     */
    public function createChatInviteLink($chatId, $name = null, $expireDate = null, $memberLimit = null, $createsJoinRequest = null)
    {
        return ChatInviteLink::fromResponse($this->call('createChatInviteLink', [
            'chat_id' => $chatId,
            'name' => $name,
            'expire_date' => $expireDate,
            'member_limit' => $memberLimit,
            'creates_join_request' => $createsJoinRequest,
        ]));
    }

    /**
     * Use this method to edit a non-primary invite link created by the bot.
     * The bot must be an administrator in the chat for this to work and must have the appropriate administrator rights.
     * Returns the edited invite link as a ChatInviteLink object.
     *
     * @param int|string $chatId Unique identifier for the target chat or
     *                           username of the target channel (in the format @channelusername)
     * @param string $inviteLink The invite link to edit
     * @param string|null $name Invite link name; 0-32 characters
     * @param int|null $expireDate Point in time (Unix timestamp) when the link will expire
     * @param int|null $memberLimit The maximum number of users that can be members of the chat simultaneously
     *                              after joining the chat via this invite link; 1-99999
     * @param bool|null $createsJoinRequest True, if users joining the chat via the link need to be approved by chat administrators.
     *                                      If True, member_limit can't be specified
     * @return ChatInviteLink
     * @throws Exception
     */
    public function editChatInviteLink($chatId, $inviteLink, $name = null, $expireDate = null, $memberLimit = null, $createsJoinRequest = null)
    {
        return ChatInviteLink::fromResponse($this->call('editChatInviteLink', [
            'chat_id' => $chatId,
            'invite_link' => $inviteLink,
            'name' => $name,
            'expire_date' => $expireDate,
            'member_limit' => $memberLimit,
            'creates_join_request' => $createsJoinRequest,
        ]));
    }

    /**
     * Use this method to revoke an invite link created by the bot.
     * If the primary link is revoked, a new link is automatically generated.
     * The bot must be an administrator in the chat for this to work and must have the appropriate administrator rights.
     * Returns the revoked invite link as ChatInviteLink object.
     *
     * @param int|string $chatId Unique identifier for the target chat or
     *                           username of the target channel (in the format @channelusername)
     * @param string $inviteLink The invite link to edit
     * @return ChatInviteLink
     * @throws Exception
     */
    public function revokeChatInviteLink($chatId, $inviteLink)
    {
        return ChatInviteLink::fromResponse($this->call('revokeChatInviteLink', [
            'chat_id' => $chatId,
            'invite_link' => $inviteLink,
        ]));
    }

    /**
     * Use this method to approve a chat join request. The bot must be an administrator in the chat for this to work and
     * must have the can_invite_users administrator right. Returns True on success.
     *
     * @param int|string $chatId Unique identifier for the target chat or username of the target channel (in the format @channelusername)
     * @param int $userId Unique identifier of the target user
     * @return bool
     * @throws Exception
     */
    public function approveChatJoinRequest($chatId, $userId)
    {
        return $this->call('approveChatJoinRequest', [
            'chat_id' => $chatId,
            'user_id' => $userId,
        ]);
    }

    /**
     * Use this method to decline a chat join request. The bot must be an administrator in the chat for this to work and
     * must have the can_invite_users administrator right. Returns True on success.
     *
     * @param int|string $chatId Unique identifier for the target chat or username of the target channel (in the format @channelusername)
     * @param int $userId Unique identifier of the target user
     * @return bool
     * @throws Exception
     */
    public function declineChatJoinRequest($chatId, $userId)
    {
        return $this->call('declineChatJoinRequest', [
            'chat_id' => $chatId,
            'user_id' => $userId,
        ]);
    }

    /**
     * Use this method to set a new profile photo for the chat. Photos can't be changed for private chats.
     * The bot must be an administrator in the chat for this to work and must have the appropriate admin rights.
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target channel
     *                           (in the format @channelusername)
     * @param \CURLFile|string $photo New chat photo, uploaded using multipart/form-data
     *
     * @return bool
     * @throws Exception
     */
    public function setChatPhoto($chatId, $photo)
    {
        return $this->call('setChatPhoto', [
            'chat_id' => $chatId,
            'photo' => $photo
        ]);
    }

    /**
     * Use this method to delete a chat photo. Photos can't be changed for private chats.
     * The bot must be an administrator in the chat for this to work and must have the appropriate admin rights.
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target channel
     *                           (in the format @channelusername)
     *
     * @return bool
     * @throws Exception
     */
    public function deleteChatPhoto($chatId)
    {
        return $this->call('deleteChatPhoto', [
            'chat_id' => $chatId
        ]);
    }

    /**
     * Use this method to change the title of a chat. Titles can't be changed for private chats.
     * The bot must be an administrator in the chat for this to work and must have the appropriate admin rights.
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target channel
     *                           (in the format @channelusername)
     * @param string $title New chat title, 1-255 characters
     *
     * @return bool
     * @throws Exception
     */
    public function setChatTitle($chatId, $title)
    {
        return $this->call('setChatTitle', [
            'chat_id' => $chatId,
            'title' => $title
        ]);
    }

    /**
     * Use this method to change the description of a supergroup or a channel.
     * The bot must be an administrator in the chat for this to work and must have the appropriate admin rights.
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target channel
     *                           (in the format @channelusername)
     * @param string|null $description New chat description, 0-255 characters
     *
     * @return bool
     * @throws Exception
     */
    public function setChatDescription($chatId, $description = null)
    {
        return $this->call('setChatDescription', [
            'chat_id' => $chatId,
            'title' => $description
        ]);
    }

    /**
     * Use this method to pin a message in a supergroup.
     * The bot must be an administrator in the chat for this to work and must have the appropriate admin rights.
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target channel
     *                           (in the format @channelusername)
     * @param int $messageId Identifier of a message to pin
     * @param bool $disableNotification
     *
     * @return bool
     * @throws Exception
     */
    public function pinChatMessage($chatId, $messageId, $disableNotification = false)
    {
        return $this->call('pinChatMessage', [
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'disable_notification' => $disableNotification
        ]);
    }

    /**
     * Use this method to unpin a message in a supergroup chat.
     * The bot must be an administrator in the chat for this to work and must have the appropriate admin rights.
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target channel
     *                           (in the format @channelusername)
     * @param int|null $messageId Identifier of a message to pin (optional)
     *
     * @return bool
     * @throws Exception
     */
    public function unpinChatMessage($chatId, $messageId = null)
    {
        return $this->call('unpinChatMessage', [
            'chat_id' => $chatId,
            'message_id' => $messageId,
        ]);
    }

    /**
     * Use this method to get up to date information about the chat
     * (current name of the user for one-on-one conversations, current username of a user, group or channel, etc.).
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target channel
     *                           (in the format @channelusername)
     *
     * @return ChatFullInfo
     * @throws Exception
     */
    public function getChat($chatId)
    {
        return ChatFullInfo::fromResponse($this->call('getChat', [
            'chat_id' => $chatId
        ]));
    }

    /**
     * Use this method to get information about a member of a chat.
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target channel
     *                           (in the format @channelusername)
     * @param int $userId
     *
     * @return ChatMember
     * @throws Exception
     */
    public function getChatMember($chatId, $userId)
    {
        return ChatMember::fromResponse($this->call('getChatMember', [
            'chat_id' => $chatId,
            'user_id' => $userId
        ]));
    }

    /**
     * Use this method for your bot to leave a group, supergroup or channel.
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target channel
     *                           (in the format @channelusername)
     *
     * @return bool
     * @throws Exception
     */
    public function leaveChat($chatId)
    {
        return $this->call('leaveChat', [
            'chat_id' => $chatId
        ]);
    }

    /**
     * Use this method to get the number of members in a chat.
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target channel
     *                           (in the format @channelusername)
     *
     * @return int
     * @throws Exception
     */
    public function getChatMembersCount($chatId)
    {
        @trigger_error(sprintf('Method "%s::%s" is deprecated. Use "getChatMemberCount"', __CLASS__, __METHOD__), \E_USER_DEPRECATED);

        return $this->call('getChatMembersCount', [
            'chat_id' => $chatId
        ]);
    }

    /**
     * Use this method to get the number of members in a chat. Returns Int on success.
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target supergroup or channel
     *                           (in the format @channelusername)
     *
     * @return int
     * @throws Exception
     */
    public function getChatMemberCount($chatId)
    {
        return $this->call('getChatMemberCount', [
            'chat_id' => $chatId
        ]);
    }

    /**
     * Use this method to get a list of administrators in a chat.
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target channel
     *                           (in the format @channelusername)
     *
     * @return ChatMember[]
     * @throws InvalidArgumentException
     * @throws Exception
     */
    public function getChatAdministrators($chatId)
    {
        return ArrayOfChatMemberEntity::fromResponse(
            $this->call(
                'getChatAdministrators',
                [
                    'chat_id' => $chatId
                ]
            )
        );
    }

    /**
     * As of v.4.0, Telegram clients support rounded square mp4 videos of up to 1 minute long.
     * Use this method to send video messages.
     * On success, the sent Message is returned.
     *
     * @param int|string $chatId chat_id or @channel_name
     * @param \CURLFile|string $videoNote
     * @param int|null $duration
     * @param int|null $length
     * @param int|null $replyToMessageId
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply|null $replyMarkup
     * @param bool $disableNotification
     * @param int|null $messageThreadId
     * @param bool|null $protectContent
     * @param bool|null $allowSendingWithoutReply
     * @param \CURLFile|\CURLStringFile|string|null $thumbnail
     * @param ReplyParameters|null $replyParameters Description of the message to reply to.
     * @param EphemeralMessageParameters|int|null $ephemeralMessageParameters For outgoing ephemeral messages, the parameters of the message, or just the unique identifier of the user who will receive it; for group and supergroup chats only.
     * @param string|null $callbackQueryId For outgoing ephemeral messages, identifier of the callback query which triggered the message if any. Ignored when $ephemeralMessageParameters is an EphemeralMessageParameters object.
     *
     * @return Message
     * @throws InvalidArgumentException
     * @throws Exception
     */
    public function sendVideoNote(
        $chatId,
        $videoNote,
        $duration = null,
        $length = null,
        $replyToMessageId = null,
        $replyMarkup = null,
        $disableNotification = false,
        $messageThreadId = null,
        $protectContent = null,
        $allowSendingWithoutReply = null,
        $thumbnail = null,
        $replyParameters = null,
        $ephemeralMessageParameters = null,
        $callbackQueryId = null
    ) {
        if (null !== $replyToMessageId || null !== $allowSendingWithoutReply) {
            @trigger_error(
                'setting $replyToMessageId or $allowSendingWithoutReply is now deprecated use $replyParameters instead',
                E_USER_DEPRECATED
            );

            $replyParameters = new ReplyParameters();
            $replyParameters->map([
                'message_id' => $replyToMessageId,
                'allow_sending_without_reply' => (bool) $allowSendingWithoutReply
            ]);
        }

        return Message::fromResponse($this->call('sendVideoNote', $this->withEphemeralParams([
            'chat_id' => $chatId,
            'video_note' => $videoNote,
            'duration' => $duration,
            'length' => $length,
            'message_thread_id' => $messageThreadId,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
            'disable_notification' => (bool) $disableNotification,
            'protect_content' => (bool) $protectContent,
            'thumbnail' => $thumbnail,
            'reply_parameters' => is_null($replyParameters) ? $replyParameters : $replyParameters->toJson()
        ], $ephemeralMessageParameters, $callbackQueryId)));
    }

    /**
     * Use this method to send a group of photos or videos as an album.
     * On success, the sent \TelegramBot\Api\Types\Message is returned.
     *
     * @param int|string $chatId
     * @param ArrayOfInputMedia $media
     * @param bool $disableNotification
     * @param int|null $replyToMessageId
     * @param int|null $messageThreadId
     * @param bool|null $protectContent
     * @param bool|null $allowSendingWithoutReply
     * @param array<string, \CURLFile|\CURLStringFile> $attachments Attachments to use in attach://<attachment>
     * @param ReplyParameters|null $replyParameters Description of the message to reply to.
     *
     * @return Message[]
     * @throws Exception
     */
    public function sendMediaGroup(
        $chatId,
        $media,
        $disableNotification = false,
        $replyToMessageId = null,
        $messageThreadId = null,
        $protectContent = null,
        $allowSendingWithoutReply = null,
        $attachments = [],
        $replyParameters = null
    ) {
        if (null !== $replyToMessageId || null !== $allowSendingWithoutReply) {
            @trigger_error(
                'setting $replyToMessageId or $allowSendingWithoutReply is now deprecated use $replyParameters instead',
                E_USER_DEPRECATED
            );

            $replyParameters = new ReplyParameters();
            $replyParameters->map([
                'message_id' => $replyToMessageId,
                'allow_sending_without_reply' => (bool) $allowSendingWithoutReply
            ]);
        }

        return ArrayOfMessages::fromResponse($this->call('sendMediaGroup', [
            'chat_id' => $chatId,
            'media' => $media->toJson(),
            'message_thread_id' => $messageThreadId,
            'disable_notification' => (bool) $disableNotification,
            'protect_content' => (bool) $protectContent,
            'reply_parameters' => is_null($replyParameters) ? $replyParameters : $replyParameters->toJson()
        ] + $attachments));
    }

    /**
     * Use this method to send a native poll. A native poll can't be sent to a private chat.
     * On success, the sent \TelegramBot\Api\Types\Message is returned.
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target channel
     *                           (in the format @channelusername)
     * @param string $question Poll question, 1-255 characters
     * @param array $options A JSON-serialized list of answer options, 2-10 strings 1-100 characters each
     * @param bool $isAnonymous True, if the poll needs to be anonymous, defaults to True
     * @param string|null $type Poll type, “quiz” or “regular”, defaults to “regular”
     * @param bool $allowsMultipleAnswers True, if the poll allows multiple answers,
     *                                    ignored for polls in quiz mode, defaults to False
     * @param string|null $correctOptionId 0-based identifier of the correct answer option, required for polls in quiz mode
     * @param bool $isClosed Pass True, if the poll needs to be immediately closed. This can be useful for poll preview.
     * @param bool $disableNotification Sends the message silently. Users will receive a notification with no sound.
     * @param int|null $replyToMessageId If the message is a reply, ID of the original message
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply|null $replyMarkup Additional interface options. A JSON-serialized object for an inline keyboard,
     *                                                                                                  custom reply keyboard, instructions to remove reply
     *                                                                                                  keyboard or to force a reply from the user.
     * @param int|null $messageThreadId Unique identifier for the target message thread (topic) of the forum; for forum supergroups only
     * @param bool|null $protectContent
     * @param bool|null $allowSendingWithoutReply
     * @param ReplyParameters|null $replyParameters Description of the message to reply to.
     *
     * @return Message
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function sendPoll(
        $chatId,
        $question,
        $options,
        $isAnonymous = false,
        $type = null,
        $allowsMultipleAnswers = false,
        $correctOptionId = null,
        $isClosed = false,
        $disableNotification = false,
        $replyToMessageId = null,
        $replyMarkup = null,
        $messageThreadId = null,
        $protectContent = null,
        $allowSendingWithoutReply = null,
        $replyParameters = null
    ) {
        if (null !== $replyToMessageId || null !== $allowSendingWithoutReply) {
            @trigger_error(
                'setting $replyToMessageId or $allowSendingWithoutReply is now deprecated use $replyParameters instead',
                E_USER_DEPRECATED
            );

            $replyParameters = new ReplyParameters();
            $replyParameters->map([
                'message_id' => $replyToMessageId,
                'allow_sending_without_reply' => (bool) $allowSendingWithoutReply
            ]);
        }

        return Message::fromResponse($this->call('sendPoll', [
            'chat_id' => $chatId,
            'question' => $question,
            'options' => json_encode($options),
            'is_anonymous' => (bool) $isAnonymous,
            'type' => (string) $type,
            'allows_multiple_answers' => (bool) $allowsMultipleAnswers,
            'correct_option_id' => (int) $correctOptionId,
            'is_closed' => (bool) $isClosed,
            'disable_notification' => (bool) $disableNotification,
            'message_thread_id' => $messageThreadId,
            'reply_markup' => $replyMarkup === null ? $replyMarkup : $replyMarkup->toJson(),
            'protect_content' => (bool) $protectContent,
            'reply_parameters' => is_null($replyParameters) ? $replyParameters : $replyParameters->toJson()
        ]));
    }

    /**
     * Use this method to send a dice, which will have a random value from 1 to 6.
     * On success, the sent Message is returned. (Yes, we're aware of the “proper” singular of die.
     * But it's awkward, and we decided to help it change. One dice at a time!)
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target channel
     *                           (in the format @channelusername)
     * @param string $emoji Emoji on which the dice throw animation is based. Currently, must be one of “🎲”,
     *                      “🎯”, “🏀”, “⚽”, or “🎰”. Dice can have values 1-6 for “🎲” and “🎯”, values 1-5 for “🏀” and “⚽”, and
     *                      values 1-64 for “🎰”. Defaults to “🎲
     * @param bool $disableNotification Sends the message silently. Users will receive a notification with no sound.
     * @param string|null $replyToMessageId If the message is a reply, ID of the original message
     * @param bool $allowSendingWithoutReply Pass True, if the message should be sent even if the specified replied-to
     *                                       message is not found,
     * @param InlineKeyboardMarkup|ReplyKeyboardMarkup|ReplyKeyboardRemove|ForceReply|null $replyMarkup Additional interface options. A JSON-serialized object for an inline keyboard,
     *                                                                                                  custom reply keyboard, instructions to remove reply
     *                                                                                                  keyboard or to force a reply from the user.
     * @param int|null $messageThreadId
     * @param bool|null $protectContent
     * @param ReplyParameters|null $replyParameters Description of the message to reply to.
     *
     * @return Message
     * @throws Exception
     * @throws HttpException
     * @throws InvalidJsonException
     */
    public function sendDice(
        $chatId,
        $emoji,
        $disableNotification = false,
        $replyToMessageId = null,
        $allowSendingWithoutReply = false,
        $replyMarkup = null,
        $messageThreadId = null,
        $protectContent = null,
        $replyParameters = null
    ) {
        if (null !== $replyToMessageId || null !== $allowSendingWithoutReply) {
            @trigger_error(
                'setting $replyToMessageId or $allowSendingWithoutReply is now deprecated use $replyParameters instead',
                E_USER_DEPRECATED
            );

            $replyParameters = new ReplyParameters();
            $replyParameters->map([
                'message_id' => $replyToMessageId,
                'allow_sending_without_reply' => (bool) $allowSendingWithoutReply
            ]);
        }

        return Message::fromResponse($this->call('sendDice', [
            'chat_id' => $chatId,
            'emoji' => $emoji,
            'disable_notification' => (bool) $disableNotification,
            'message_thread_id' => $messageThreadId,
            'reply_markup' => $replyMarkup === null ? $replyMarkup : $replyMarkup->toJson(),
            'protect_content' => (bool) $protectContent,
            'reply_parameters' => is_null($replyParameters) ? $replyParameters : $replyParameters->toJson()
        ]));
    }

    /**
     * Use this method to stop a poll which was sent by the bot.
     * On success, the stopped \TelegramBot\Api\Types\Poll with the final results is returned.
     *
     * @param int|string $chatId
     * @param int $messageId
     * @param InlineKeyboardMarkup|null $replyMarkup
     * @return Poll
     * @throws InvalidArgumentException
     * @throws Exception
     */
    public function stopPoll(
        $chatId,
        $messageId,
        $replyMarkup = null
    ) {
        return Poll::fromResponse($this->call('stopPoll', [
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'reply_markup' => is_null($replyMarkup) ? $replyMarkup : $replyMarkup->toJson(),
        ]));
    }

    /**
     * Use this method to create a topic in a forum supergroup chat.
     * The bot must be an administrator in the chat for this to work
     * and must have the can_manage_topics administrator rights.
     * Returns information about the created topic as a ForumTopic object.
     *
     * @param int|string $chatId Unique identifier for the target chat or username of the target supergroup (in the format @supergroupusername)
     * @param string $name Topic name, 1-128 characters
     * @param int $iconColor Color of the topic icon in RGB format.
     *                       Currently, must be one of 7322096 (0x6FB9F0), 16766590 (0xFFD67E), 13338331 (0xCB86DB),
     *                       9367192 (0x8EEE98), 16749490 (0xFF93B2), or 16478047 (0xFB6F5F)
     * @param int|null $iconCustomEmojiId Unique identifier of the custom emoji shown as the topic icon.
     *                                    Use getForumTopicIconStickers to get all allowed custom emoji identifiers.
     *
     * @return ForumTopic
     *
     * @throws Exception
     *
     * @author bernard-ng <bernard@devscast.tech>
     */
    public function createForumTopic(
        $chatId,
        $name,
        $iconColor,
        $iconCustomEmojiId = null
    ) {
        return ForumTopic::fromResponse($this->call('createForumTopic', [
            'chat_id' => $chatId,
            'name' => $name,
            'icon_color' => $iconColor,
            'icon_custom_emoji_id' => $iconCustomEmojiId,
        ]));
    }

    /**
     * Use this method to edit name and icon of a topic in a forum supergroup chat.
     * The bot must be an administrator in the chat for this to work and must have can_manage_topics administrator rights,
     * unless it is the creator of the topic. Returns True on success.
     *
     * @param int|string $chatId Unique identifier for the target chat or username of the target supergroup (in the format @supergroupusername)
     * @param int $messageThreadId Unique identifier for the target message thread of the forum topic
     * @param string $name Topic name, 1-128 characters
     * @param int|null $iconCustomEmojiId Unique identifier of the custom emoji shown as the topic icon.
     *                                    Use getForumTopicIconStickers to get all allowed custom emoji identifiers.
     *
     * @return bool
     * @throws Exception
     *
     * @author bernard-ng <bernard@devscast.tech>
     */
    public function editForumTopic(
        $chatId,
        $messageThreadId,
        $name,
        $iconCustomEmojiId = null
    ) {
        return $this->call('editForumTopic', [
            'chat_id' => $chatId,
            'message_thread_id' => $messageThreadId,
            'name' => $name,
            'icon_custom_emoji_id' => $iconCustomEmojiId,
        ]);
    }

    /**
     * Use this method to delete a topic in a forum supergroup chat.
     * The bot must be an administrator in the chat for this to work and must have can_manage_topics administrator rights,
     * unless it is the creator of the topic. Returns True on success.
     *
     * @param int|string $chatId Unique identifier for the target chat or username of the target supergroup (in the format @supergroupusername)
     * @param int $messageThreadId Unique identifier for the target message thread of the forum topic
     *
     * @return bool
     * @throws Exception
     *
     * @author bernard-ng <bernard@devscast.tech>
     */
    public function closeForumTopic($chatId, $messageThreadId)
    {
        return $this->call('closeForumTopic', [
            'chat_id' => $chatId,
            'message_thread_id' => $messageThreadId,
        ]);
    }

    /**
     * Use this method to reopen a closed topic in a forum supergroup chat.
     * The bot must be an administrator in the chat for this to work and must have the can_manage_topics administrator rights,
     * unless it is the creator of the topic. Returns True on success.
     *
     * @param int|string $chatId Unique identifier for the target chat or username of the target supergroup (in the format @supergroupusername)
     * @param int $messageThreadId Unique identifier for the target message thread of the forum topic
     *
     * @return bool
     * @throws Exception
     *
     * @author bernard-ng <bernard@devscast.tech>
     */
    public function reopenForumTopic($chatId, $messageThreadId)
    {
        return $this->call('reopenForumTopic', [
            'chat_id' => $chatId,
            'message_thread_id' => $messageThreadId,
        ]);
    }

    /**
     * Use this method to delete a forum topic along with all its messages in a forum supergroup chat.
     * The bot must be an administrator in the chat for this to work and must have the can_delete_messages administrator rights.
     * Returns True on success.
     *
     * @param int|string $chatId Unique identifier for the target chat or username of the target supergroup (in the format @supergroupusername)
     * @param int $messageThreadId Unique identifier for the target message thread of the forum topic
     *
     * @return bool
     * @throws Exception
     *
     * @author bernard-ng <bernard@devscast.tech>
     */
    public function deleteForumTopic($chatId, $messageThreadId)
    {
        return $this->call('deleteForumTopic', [
            'chat_id' => $chatId,
            'message_thread_id' => $messageThreadId,
        ]);
    }

    /**
     * Use this method to clear the list of pinned messages in a forum topic.
     * The bot must be an administrator in the chat for this to work and must have the can_pin_messages administrator right in the supergroup.
     * Returns True on success.
     *
     * @param int|string $chatId Unique identifier for the target chat or username of the target supergroup (in the format @supergroupusername)
     * @param int $messageThreadId Unique identifier for the target message thread of the forum topic
     *
     * @return bool
     * @throws Exception
     *
     * @author bernard-ng <bernard@devscast.tech>
     */
    public function unpinAllForumTopicMessages($chatId, $messageThreadId)
    {
        return $this->call('unpinAllForumTopicMessages', [
            'chat_id' => $chatId,
            'message_thread_id' => $messageThreadId,
        ]);
    }

    /**
     * Use this method to get custom emoji stickers, which can be used as a forum topic icon by any user.
     * Requires no parameters. Returns an Array of Sticker objects.
     *
     * @return Sticker[]
     * @throws Exception
     *
     * @author bernard-ng <bernard@devscast.tech>
     */
    public function getForumTopicIconStickers()
    {
        return ArrayOfSticker::fromResponse($this->call('getForumTopicIconStickers'));
    }

    /**
     * @param string $webAppQueryId
     * @param AbstractInlineQueryResult $result
     * @return SentWebAppMessage
     * @throws Exception
     * @throws HttpException
     * @throws InvalidArgumentException
     * @throws InvalidJsonException
     */
    public function answerWebAppQuery($webAppQueryId, $result)
    {
        return SentWebAppMessage::fromResponse($this->call('answerWebAppQuery', [
            'web_app_query_id' => $webAppQueryId,
            'result' => $result->toJson(),
        ]));
    }

    /**
     * Enable proxy for curl requests. Empty string will disable proxy.
     *
     * @param string $proxyString
     * @param bool $socks5
     *
     * @return BotApi
     */
    public function setProxy($proxyString = '', $socks5 = false)
    {
        @trigger_error(sprintf('Method "%s:%s" is deprecated. Manage options on HttpClient instance', __CLASS__, __METHOD__), \E_USER_DEPRECATED);

        if (method_exists($this->httpClient, 'setProxy')) {
            $this->httpClient->setProxy($proxyString, $socks5);
        }

        return $this;
    }

    /**
     * Use this method to change the chosen reactions on a message.
     * Service messages can't be reacted to.
     * Automatically forwarded messages from a channel to its discussion group have the same available reactions as messages in the channel.
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target channel (in the format @channelusername)
     * @param int $messageId Identifier of the target message.
     * @param ArrayOfReactionType $reaction A list of reaction types to set on the message.
     * @param bool $isBig Pass `true` to set the reaction with a big animation
     *
     * @return bool
     * @throws Exception
     *
     * @author bernard-ng <bernard@devscast.tech>
     */
    public function setMessageReaction($chatId, $messageId, $reaction, $isBig = false)
    {
        $data = [
            'chat_id'    => $chatId,
            'message_id' => $messageId,
        ];

        if ($reaction) {
            $data['reaction'] = json_encode(array_map(fn($reaction) => json_decode($reaction->toJson(), true), $reaction));
        }

        if ($isBig) {
            $data['is_big'] = $isBig;
        }

        return $this->call('setMessageReaction', $data);
    }

    /**
     * Use this method to delete multiple messages simultaneously.
     * If some of the specified messages can't be found, they are skipped.
     * Returns True on success.
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target channel (in the format @channelusername)
     * @param int[] $messageIds A JSON-serialized list of 1-100 identifiers of messages to delete. See deleteMessage for limitations on which messages can be deleted
     *
     * @return bool
     * @throws Exception
     *
     * @author bernard-ng <bernard@devscast.tech>
     */
    public function deleteMessages($chatId, $messageIds)
    {
        return $this->call('deleteMessages', [
            'chat_id' => $chatId,
            'message_ids' => $messageIds
        ]);
    }

    /**
     * Use this method to forward multiple messages of any kind.
     * If some of the specified messages can't be found or forwarded, they are skipped.
     * Service messages and messages with protected content can't be forwarded.
     * Album grouping is kept for forwarded messages.
     * On success, an array of MessageId of the sent messages is returned.
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target channel (in the format @channelusername)
     * @param string|int $fromChatId Unique identifier for the chat where the original messages were sent (or channel username in the format @channelusername)
     * @param int[] $messageIds A JSON-serialized list of 1-100 identifiers of messages in the chat from_chat_id to forward. The identifiers must be specified in a strictly increasing order.
     * @param bool $disableNotification Sends the messages silently. Users will receive a notification with no sound.
     * @param int|null $messageThreadId Unique identifier for the target message thread (topic) of the forum; for forum supergroups only
     * @param bool $protectContent Protects the contents of the forwarded messages from forwarding and saving
     *
     * @return int[]
     * @throws Exception
     *
     * @author bernard-ng <bernard@devscast.tech>
     */
    public function forwardMessages(
        $chatId,
        $fromChatId,
        $messageIds,
        $messageThreadId = null,
        $disableNotification = false,
        $protectContent = false
    ) {
        return $this->call('forwardMessages', [
            'chat_id' => $chatId,
            'from_chat_id' => $fromChatId,
            'message_ids' => $messageIds,
            'message_thread_id' => $messageThreadId,
            'disable_notification' => (bool) $disableNotification,
            'protect_content' => (bool) $protectContent
        ]);
    }

    /**
     * Use this method to copy messages of any kind.
     * If some of the specified messages can't be found or copied, they are skipped.
     * Service messages, paid media messages, giveaway messages, giveaway winners messages, and invoice messages can't be copied
     *
     * A quiz poll can be copied only if the value of the field correct_option_id is known to the bot.
     * The method is analogous to the method forwardMessages, but the copied messages don't have a link to the original message. Album grouping is kept for copied messages.
     *
     * On success, an array of MessageId of the sent messages is returned.
     *
     * @param string|int $chatId Unique identifier for the target chat or username of the target channel (in the format @channelusername)
     * @param string|int $fromChatId Unique identifier for the chat where the original messages were sent (or channel username in the format @channelusername)
     * @param int[] $messageIds A JSON-serialized list of 1-100 identifiers of messages in the chat from_chat_id to copy. The identifiers must be specified in a strictly increasing order.
     * @param int|null $messageThreadId Unique identifier for the target message thread (topic) of the forum; for forum supergroups only
     * @param bool $disableNotification Sends the messages silently. Users will receive a notification with no sound.
     * @param bool $protectContent Protects the contents of the copied messages from forwarding and saving
     * @param bool $removeCaption Pass True to copy the messages without their captions
     *
     * @return int[]
     * @throws Exception
     *
     * @author bernard-ng <bernard@devscast.tech>
     */
    public function copyMessages(
        $chatId,
        $fromChatId,
        $messageIds,
        $messageThreadId,
        $disableNotification = false,
        $protectContent = false,
        $removeCaption = false
    ) {
        return $this->call('copyMessages', [
            'chat_id' => $chatId,
            'from_chat_id' => $fromChatId,
            'message_ids' => $messageIds,
            'message_thread_id' => $messageThreadId,
            'disable_notification' => (bool) $disableNotification,
            'protect_content' => (bool) $protectContent,
            'remove_caption' => (bool) $removeCaption
        ]);
    }

    /**
     * Use this method to get the list of boosts added to a chat by a user. Requires administrator rights in the chat.
     * Returns a UserChatBoosts object.
     *
     * @param string|int $chatId Unique identifier for the chat or username of the channel (in the format @channelusername)
     * @param int $userId Unique identifier of the target user
     *
     * @return UserChatBoosts
     * @throws Exception
     *
     * @author bernard-ng <bernard@devscast.tech>
     */
    public function getUserChatBoosts($chatId, $userId)
    {
        return UserChatBoosts::fromResponse($this->call('getUserChatBoosts', [
            'chat_id' => $chatId,
            'user_id' => $userId
        ]));
    }

    /**
     * Set an option for a cURL transfer
     *
     * @param int $option The CURLOPT_XXX option to set
     * @param mixed $value The value to be set on option
     *
     * @return void
     */
    public function setCurlOption($option, $value)
    {
        @trigger_error(sprintf('Method "%s:%s" is deprecated. Manage options on http client instance', __CLASS__, __METHOD__), \E_USER_DEPRECATED);

        if (method_exists($this->httpClient, 'setOption')) {
            $this->httpClient->setOption($option, $value);
        }
    }

    /**
     * Unset an option for a cURL transfer
     *
     * @param int $option The CURLOPT_XXX option to unset
     *
     * @return void
     */
    public function unsetCurlOption($option)
    {
        @trigger_error(sprintf('Method "%s:%s" is deprecated. Manage options on http client instance', __CLASS__, __METHOD__), \E_USER_DEPRECATED);

        if (method_exists($this->httpClient, 'unsetOption')) {
            $this->httpClient->unsetOption($option);
        }
    }

    /**
     * Clean custom options
     *
     * @return void
     */
    public function resetCurlOptions()
    {
        @trigger_error(sprintf('Method "%s:%s" is deprecated. Manage options on http client instance', __CLASS__, __METHOD__), \E_USER_DEPRECATED);

        if (method_exists($this->httpClient, 'resetOptions')) {
            $this->httpClient->resetOptions();
        }
    }
}
