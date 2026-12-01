# Changelog

All Notable changes to `PHP Telegram Bot Api` will be documented in this file

## 3.0.0 - YYYY-MM-DD
- Update the [sticker methods](https://core.telegram.org/bots/api#stickers) to the current Bot API, including
  custom emoji sticker sets:
  - Add `\TelegramBot\Api\Types\InputSticker`. New files are uploaded by referencing them from `InputSticker` with
    `"attach://<name>"` and passing the `["<name>" => new \CURLFile(...)]` pairs in the method's `$attachments`
  - **BC break:** `\TelegramBot\Api\BotApi::createNewStickerSet` now takes `$userId, $name, $title, InputSticker[] $stickers,
    $stickerType = null, $needsRepainting = null, $attachments = []`. The `$emojis`, `$pngSticker`, `$tgsSticker`,
    `$webmSticker` and `$maskPosition` parameters were removed, as Telegram no longer accepts them
  - **BC break:** `\TelegramBot\Api\BotApi::addStickerToSet` now takes `$userId, $name, InputSticker $sticker, $attachments = []`
  - **BC break:** `\TelegramBot\Api\BotApi::uploadStickerFile` now takes `$userId, $sticker, $stickerFormat`
    (`$pngSticker` was renamed, `$stickerFormat` is required)
  - **BC break:** `\TelegramBot\Api\BotApi::setStickerSetThumbnail` now takes `$name, $userId, $format, $thumbnail = null`
    (`$format` is required) and calls `setStickerSetThumbnail` instead of the removed `setStickerSetThumb` endpoint.
    The deprecated `\TelegramBot\Api\BotApi::setStickerSetThumb` alias was removed
  - Add `\TelegramBot\Api\BotApi::replaceStickerInSet`, `deleteStickerFromSet`, `deleteStickerSet`, `setStickerSetTitle`,
    `setStickerEmojiList`, `setStickerKeywords`, `setStickerMaskPosition` and `setCustomEmojiStickerSetThumbnail` api methods
  - Fix `\TelegramBot\Api\BotApi::getCustomEmojiStickers`: it sent the identifiers as a PHP array instead of a JSON
    array and decoded the result as a `StickerSet`, so it always failed. It now returns `Sticker[]`, and
    `$customEmojiIds` is required
  - Fix `\TelegramBot\Api\Types\StickerSet` decoding: `is_animated` and `is_video` are no longer required (Telegram
    removed them in Bot API 7.2), so `getStickerSet` failed with "Validation failed. Missing required parameters".
    `StickerSet::getIsAnimated()` and `getIsVideo()` are deprecated and return `null` for current responses
  - Add `\TelegramBot\Api\Types\Sticker::$needsRepainting` field
- Add `\TelegramBot\Api\Types\KeyboardButton::$iconCustomEmojiId` and `$style` fields, as in `InlineKeyboardButton`
- Fix `\TelegramBot\Api\BaseType::toJson` serializing objects nested in arrays as empty JSON objects: only the first
  level of an array was converted, so `new InlineKeyboardMarkup([[$button]])` with `InlineKeyboardButton` (or
  `KeyboardButton` in `ReplyKeyboardMarkup`) objects was sent as `{"inline_keyboard":[[{}]]}`. Arrays are now walked
  recursively, and an object in a scalar-mapped field is serialized too. `AbstractRichType` reuses this serialization
  instead of its own copy
- Fix `\TelegramBot\Api\Http\PsrHttpClient` failing to upload files when the request also had an integer, float or
  boolean parameter (such as `chat_id` or `user_id`): the multipart builder accepts only strings
- Add support for the bot's own profile photo:
  - Add `\TelegramBot\Api\BotApi::setMyProfilePhoto` api method
  - Add `\TelegramBot\Api\BotApi::removeMyProfilePhoto` api method
  - Add `\TelegramBot\Api\Types\InputProfilePhoto`, `InputProfilePhotoStatic` and `InputProfilePhotoAnimated`
- Add the Bot API 10.5 bot settings:
  - Add `\TelegramBot\Api\BotApi::setMySettings` api method
  - Add `\TelegramBot\Api\Types\BotFullInfo`; `\TelegramBot\Api\BotApi::getMe` now returns it. It extends `User`,
    so code expecting a `User` from `getMe` keeps working.
  - **BC break:** `\TelegramBot\Api\Types\User::$canJoinGroups`, `$canReadAllGroupMessages`, `$supportsInlineQueries`
    and `$canConnectToBusiness` (and their accessors) moved to `BotFullInfo`, as Telegram no longer returns them
    in `User`. Calling them on the result of `getMe` is unaffected.
- Add support for [Rich Messages](https://core.telegram.org/bots/api#rich-messages) (Bot API 10.1 - 10.3):
  - Add `\TelegramBot\Api\BotApi::sendRichMessage` api method
  - Add `\TelegramBot\Api\BotApi::sendRichMessageDraft` api method
  - Add the `\TelegramBot\Api\Types\Rich` namespace with `RichMessage`, `RichText`, `RichBlock`,
    `RichMessageButton`, `RichBlockCaption`, `RichBlockTableCell`, `RichBlockListItem` and every
    `RichText*` / `RichBlock*` entity, including the Bot API 10.3 additions `RichTextButton`,
    `RichBlockButtons`, `RichBlockDocument` and `RichBlockExpandableBlockQuotation`
  - Add `InputRichMessage`, `InputRichMessageMedia`, `InputRichBlock`, `InputRichBlockListItem` and every
    `InputRichBlock*` block, including the Bot API 10.3 additions `InputRichBlockButtons`,
    `InputRichBlockDocument` and `InputRichBlockExpandableBlockQuotation`
  - Add `\TelegramBot\Api\Types\Rich\RichBlockTable::$isCompact` and `InputRichBlockTable::$isCompact` fields
  - Add `\TelegramBot\Api\Types\Message::$richMessage` field
  - Add `$richMessage` parameter to `\TelegramBot\Api\BotApi::editMessageText` and `editEphemeralMessageText`
    (`$text` is no longer required in either method)
  - Add `\TelegramBot\Api\Types\Inline\InputMessageContent\Rich` to send a rich message as an inline query result
  - Add `\TelegramBot\Api\Types\InputMedia\InputMediaVoiceNote`
- Update the ephemeral message parameters to Bot API 10.3:
  - Add `\TelegramBot\Api\Types\EphemeralMessageParameters` with the new `$replaceCallbackQueryMessage` field
  - **BC break:** every sending method now sends a single `ephemeral_message_parameters` object instead of the
    `receiver_user_id` / `callback_query_id` pair. The `$receiverUserId` parameter was renamed to
    `$ephemeralMessageParameters` and accepts either an `EphemeralMessageParameters` object or, as a shorthand,
    the receiver identifier as before.
  - Add `$showCaptionAboveMedia` parameter to `\TelegramBot\Api\BotApi::editEphemeralMessageCaption`
  - Add `$attachments` parameter to `\TelegramBot\Api\BotApi::editEphemeralMessageMedia`, which now supports
    uploading new files
- Add the remaining Bot API 10.3 changes:
  - Add `\TelegramBot\Api\Types\DisabledButton` and `\TelegramBot\Api\Types\Inline\InlineKeyboardButton::$disabled` field
  - Add `\TelegramBot\Api\Types\Inline\InlineKeyboardMarkup::$forceReply` and `\TelegramBot\Api\Types\ReplyKeyboardMarkup::$forceReply` fields
  - Add `\TelegramBot\Api\Types\ChatAdministratorRights::$canSendWelcomeMessages` and `\TelegramBot\Api\Types\ChatMemberAdministrator::$canSendWelcomeMessages` fields
  - Add `$canSendWelcomeMessages` parameter to `\TelegramBot\Api\BotApi::promoteChatMember`
  - Add `\TelegramBot\Api\Types\MessageGenerationStopped`, the `\TelegramBot\Api\Types\Update::$stoppedMessageGeneration`
    field and the `\TelegramBot\Api\Client::stoppedMessageGeneration` handler
  - Add `\TelegramBot\Api\Types\Community`, `\TelegramBot\Api\Types\CommunityChatJoined` and the
    `\TelegramBot\Api\Types\Message::$communityChatJoined` field (plus `$communityChatAdded` / `$communityChatRemoved` from Bot API 10.2)
  - Add `\TelegramBot\Api\Types\UniqueGiftInfo::$text`, `$entities` and `$isPrivate` fields
- Fix `\TelegramBot\Api\BaseType::map` dropping fields sent as an empty JSON object, which made every marker type
  (`ForumTopicClosed`, `GeneralForumTopicHidden`, `DisabledButton`, ...) decode to `null`
- Fix `\TelegramBot\Api\Types\BackgroundType` and `BackgroundFill` decoding: they instantiated the abstract base
  class, so every update with a `chat_background_set` service message crashed. The base classes now pick the concrete
  type by `type` and decode an unknown one to themselves
- Fix `\TelegramBot\Api\BotApi::call` sending the parameters a caller didn't pass: the curl client sent every null
  as an empty string, and Telegram rejects an empty `rich_message`, so every `editMessageText` without rich content
  failed with `400 rich message must be non-empty`. Null parameters are now dropped for every HTTP client; `''`,
  `false`, `0` and `'0'` are still sent
- Fix `\TelegramBot\Api\Types\ReactionType` decoding: it instantiated the abstract base class. The base class now
  picks the concrete type by `type` and decodes an unknown one to itself; `ArrayOfReactionType` no longer drops
  the reactions it doesn't know
- Add `\TelegramBot\Api\Types\ReactionTypePaid`
- Fix `\TelegramBot\Api\Types\MessageReactionCountUpdated::$reactions` decoding: it is a list of `ReactionCount`
  (new `ArrayOfReactionCount`), but was decoded as `ReactionType` entries and therefore always came out empty
- Fix `\TelegramBot\Api\BotApi::editMessageText` never sending the `$linkPreviewOptions` it was given
- Fix `\TelegramBot\Api\Types\Sticker::$premiumAnimation` decoding to a raw array instead of a `File`
- Add `\TelegramBot\Api\Types\Sticker::$thumbnail` field (`$thumb` is deprecated since Bot API 6.6)
- Fix `\TelegramBot\Api\Types\InputMedia\InputMediaPhoto` not setting its `type` when built by hand
- Add support for [Ephemeral Messages](https://core.telegram.org/bots/api#ephemeral-messages-and-commands) (Bot API 10.2):
  - Add `\TelegramBot\Api\Types\BotCommand::$isEphemeral` field
  - Add `\TelegramBot\Api\Types\Message::$receiverUser` field
  - Add `\TelegramBot\Api\Types\Message::$ephemeralMessageId` field
  - Add `\TelegramBot\Api\Types\ReplyParameters::$ephemeralMessageId` field, `$messageId` is no longer required
    (`\TelegramBot\Api\Types\ReplyParameters::fromResponse` now requires one of `message_id` / `ephemeral_message_id`)
  - Add `$ephemeralMessageParameters` and `$callbackQueryId` parameters to `\TelegramBot\Api\BotApi::sendMessage`, `sendAnimation`, `sendAudio`, `sendContact`, `sendDocument`, `sendLocation`, `sendPhoto`, `sendSticker`, `sendVenue`, `sendVideo`, `sendVideoNote` and `sendVoice`
  - Add `\TelegramBot\Api\BotApi::editEphemeralMessageText` api method
  - Add `\TelegramBot\Api\BotApi::editEphemeralMessageMedia` api method
  - Add `\TelegramBot\Api\BotApi::editEphemeralMessageCaption` api method
  - Add `\TelegramBot\Api\BotApi::editEphemeralMessageReplyMarkup` api method
  - Add `\TelegramBot\Api\BotApi::deleteEphemeralMessage` api method
- Fix invalid composer package name (`steelice/TelegramBotApi` -> `steelice/telegram-bot-api`) that made `composer install` fail
- Add `\TelegramBot\Api\Types\Update::$myChatMember` field
- Add `\TelegramBot\Api\Types\Update::$chatMember` field
- Add `\TelegramBot\Api\Types\Update::$chatJoinRequest` field
- Add `\TelegramBot\Api\BotApi::createChatInviteLink` api method
- Add `\TelegramBot\Api\BotApi::editChatInviteLink` api method
- Add `\TelegramBot\Api\BotApi::revokeChatInviteLink` api method
- Add `\TelegramBot\Api\BotApi::approveChatJoinRequest` api method
- Add `\TelegramBot\Api\BotApi::declineChatJoinRequest` api method
- Add support for third party http clients (`psr/http-client` and `symfony/http-client`)
- Add support for local bot API server
- Add method `\TelegramBot\Api\BotApi::validateWebAppData` to validate `window.Telegram.WebApp.initData`
- Add `\TelegramBot\Api\Types\Message::$videoNote` field
- Drop php < 8.1
- Add `\TelegramBot\Api\Types\Update::$messageReaction` field
- Add `\TelegramBot\Api\Types\Update::$messageReactionCount` field
- Add `\TelegramBot\Api\BotApi::setMessageReaction` api method
- Add `\TelegramBot\Api\BotApi::deleteMessages` api method
- Add `\TelegramBot\Api\BotApi::copyMessages` api method
- Add `\TelegramBot\Api\BotApi::forwardMessages` api method
- Add `\TelegramBot\Api\BotApi::getUserChatBoosts` api method

### Deprecated
- Deprecate `reply_to_message_id` and `allow_sending_without_reply` parameters to `\TelegramBot\Api\BotApi` methods. Use `reply_parameters` instead.
- Deprecate `disable_web_page_preview` parameter to `\TelegramBot\Api\BotApi` methods. Use `link_preview_options` instead.

## 2.5.0 - 2023-08-09

### Added
- Add missing `protect_content` and `allow_sending_without_reply` parameters to `\TelegramBot\Api\BotApi` methods
- Add support `attach://<file_attach_name>` in `\TelegramBot\Api\BotApi` methods `sendMediaGroup`, `createNewStickerSet`, `addStickerToSet`, `editMessageMedia`
- Rename `thumb` to `thumbnail` parameter in `Animation`, `Document`, `Sticker`, `StickerSet`, `Video`, `VideoNote` types
- Rename `thumb_*` to `thumbnail_*` parameter in `Inline/QueryResult` types
- Add missing phpDoc for `$replyMarkup` parameters
- Fix phpDoc for `\TelegramBot\Api\BotApi::setWebhook` `$allowedUpdates` parameter. Automatically serialize if array passed
- Fix phpDoc for `\TelegramBot\Api\Types\Message::$newChatMembers`
- Add `\TelegramBot\Api\BotApi::getChatMemberCount` method
- Add `\TelegramBot\Api\BotApi::banChatMember` method
- Add `$messageId` to `\TelegramBot\Api\BotApi::unpinChatMessage`
- Add `\TelegramBot\Api\Types\ForceReply::$inputFieldPlaceholder` property

### Deprecated
- Deprecate using `thumb*` methods in `\TelegramBot\Api\BotApi`
- Deprecate method `\TelegramBot\Api\BotApi::setStickerSetThumb`. Use `\TelegramBot\Api\BotApi::setStickerSetThumbnail` instead
- Deprecate `\TelegramBot\Api\Types\ReplyKeyboardHide` class
- Deprecate `\TelegramBot\Api\BotApi::getChatMembersCount`. Use `\TelegramBot\Api\BotApi::getChatMemberCount` instead
- Deprecate `\TelegramBot\Api\BotApi::kickChatMember`. Use `\TelegramBot\Api\BotApi::banChatMember` instead 

## 2.4.0 - 2023-05-11

### Added
- Add `\TelegramBot\Api\Types\Venue` mapping (`foursquare_type`, `google_place_id`, `google_place_type`)
- Add `scope` and `languageCode` parameters to `\TelegramBot\Api\BotApi::setMyCommands`
- Add WebApp support: `\TelegramBot\Api\BotApi::answerWebAppQuery` method and `\TelegramBot\Api\Types\Message::$webAppData` property
- Add `\TelegramBot\Api\Types\ReplyKeyboardMarkup::$isPersistent` property
- Add `\TelegramBot\Api\Types\ReplyKeyboardMarkup::$inputFieldPlaceholder` property

### Fixed
- Fix `\TelegramBot\Api\Collection\Collection::addItem` max count constraint (#333)
- Fix `\TelegramBot\Api\Types\StickerSet` mapping
- Fix `\TelegramBot\Api\BotApi::copyMessage` not returning `\TelegramBot\Api\Types\MessageId`
- Fix new `$messageThreadId` parameter in `\TelegramBot\Api\BotApi` methods placed not in the end of the list of parameters

### Changed
- `\TelegramBot\Api\BotApi::getMyCommands` now returns instance `\TelegramBot\Api\Types\ArrayOfBotCommand` instead of `\TelegramBot\Api\Types\BotCommand` array
- `\TelegramBot\Api\BotApi::setMyCommands` now accepts instance of `\TelegramBot\Api\Types\ArrayOfBotCommand` instead of `\TelegramBot\Api\Types\BotCommand` array

### Deprecated
- Deprecate `\TelegramBot\Api\Botan` class
- Deprecate `$trackerToken` parameter in `\TelegramBot\Api\BotApi::__construct`
- Deprecate `$trackerToken` parameter in `\TelegramBot\Api\Events\EventCollection::__construct`
- Deprecate `\TelegramBot\Api\Types\PollAnswer::getFrom` use `\TelegramBot\Api\Types\PollAnswer::getUser` instead
- Deprecate passing array of BotCommand to `\TelegramBot\Api\BotApi::setMyCommands`. Use `\TelegramBot\Api\Types\ArrayOfBotCommand` instead
