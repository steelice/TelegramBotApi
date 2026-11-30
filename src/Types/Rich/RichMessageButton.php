<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\TypeInterface;
use TelegramBot\Api\Types\CopyTextButton;
use TelegramBot\Api\Types\DisabledButton;
use TelegramBot\Api\Types\Inline\SwitchInlineQueryChosenChat;
use TelegramBot\Api\Types\LoginUrl;
use TelegramBot\Api\Types\WebAppInfo;

/**
 * Class RichMessageButton
 * This object represents a button in a RichMessage. Exactly one of the fields other than text and style must be used to specify the type of the button.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichMessageButton extends AbstractRichType implements TypeInterface
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['text'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'text' => RichText::class,
        'style' => true,
        'url' => true,
        'callback_data' => true,
        'web_app' => WebAppInfo::class,
        'login_url' => LoginUrl::class,
        'switch_inline_query' => true,
        'switch_inline_query_current_chat' => true,
        'switch_inline_query_chosen_chat' => SwitchInlineQueryChosenChat::class,
        'copy_text' => CopyTextButton::class,
        'disabled' => DisabledButton::class,
    ];

    /**
     * Text of the button. May contain only plain text, RichTextCustomEmoji and RichTextDateTime entities.
     *
     * @var string|array|RichText
     */
    protected $text;

    /**
     * Optional. Style of the button; one of “danger”, “success”, “primary” or “link”
     *
     * @var string|null
     */
    protected $style;

    /**
     * Optional. HTTP or tg:// URL to be opened when the button is pressed
     *
     * @var string|null
     */
    protected $url;

    /**
     * Optional. Data to be sent in a callback query to the bot when the button is pressed, 1-64 bytes
     *
     * @var string|null
     */
    protected $callbackData;

    /**
     * Optional. Description of the Web App that will be launched when the user presses the button
     *
     * @var WebAppInfo|null
     */
    protected $webApp;

    /**
     * Optional. An HTTPS URL used to automatically authorize the user
     *
     * @var LoginUrl|null
     */
    protected $loginUrl;

    /**
     * Optional. If set, pressing the button will prompt the user to select one of their chats
     *
     * @var string|null
     */
    protected $switchInlineQuery;

    /**
     * Optional. If set, pressing the button will insert the bot's username and the specified inline query in the current chat's input field
     *
     * @var string|null
     */
    protected $switchInlineQueryCurrentChat;

    /**
     * Optional. If set, pressing the button will prompt the user to select one of their chats of the specified type
     *
     * @var SwitchInlineQueryChosenChat|null
     */
    protected $switchInlineQueryChosenChat;

    /**
     * Optional. A button that copies the specified text to the clipboard
     *
     * @var CopyTextButton|null
     */
    protected $copyText;

    /**
     * Optional. If set, then the button is disabled and does nothing
     *
     * @var DisabledButton|null
     */
    protected $disabled;

    /**
     * @param string|array|RichText|null $text
     * @param string|null $style
     * @param string|null $url
     * @param string|null $callbackData
     * @param WebAppInfo|null $webApp
     * @param LoginUrl|null $loginUrl
     * @param string|null $switchInlineQuery
     * @param string|null $switchInlineQueryCurrentChat
     * @param SwitchInlineQueryChosenChat|null $switchInlineQueryChosenChat
     * @param CopyTextButton|null $copyText
     * @param DisabledButton|null $disabled
     */
    public function __construct(
        $text = null,
        $style = null,
        $url = null,
        $callbackData = null,
        $webApp = null,
        $loginUrl = null,
        $switchInlineQuery = null,
        $switchInlineQueryCurrentChat = null,
        $switchInlineQueryChosenChat = null,
        $copyText = null,
        $disabled = null
    ) {
        if (null !== $text) {
            $this->text = $text;
        }

        $this->style = $style;
        $this->url = $url;
        $this->callbackData = $callbackData;
        $this->webApp = $webApp;
        $this->loginUrl = $loginUrl;
        $this->switchInlineQuery = $switchInlineQuery;
        $this->switchInlineQueryCurrentChat = $switchInlineQueryCurrentChat;
        $this->switchInlineQueryChosenChat = $switchInlineQueryChosenChat;
        $this->copyText = $copyText;
        $this->disabled = $disabled;
    }

    /**
     * @return string|array|RichText
     */
    public function getText()
    {
        return $this->text;
    }

    /**
     * @param string|array|RichText $text
     * @return void
     */
    public function setText($text)
    {
        $this->text = $text;
    }

    /**
     * @return string|null
     */
    public function getStyle()
    {
        return $this->style;
    }

    /**
     * @param string|null $style
     * @return void
     */
    public function setStyle($style)
    {
        $this->style = $style;
    }

    /**
     * @return string|null
     */
    public function getUrl()
    {
        return $this->url;
    }

    /**
     * @param string|null $url
     * @return void
     */
    public function setUrl($url)
    {
        $this->url = $url;
    }

    /**
     * @return string|null
     */
    public function getCallbackData()
    {
        return $this->callbackData;
    }

    /**
     * @param string|null $callbackData
     * @return void
     */
    public function setCallbackData($callbackData)
    {
        $this->callbackData = $callbackData;
    }

    /**
     * @return WebAppInfo|null
     */
    public function getWebApp()
    {
        return $this->webApp;
    }

    /**
     * @param WebAppInfo|null $webApp
     * @return void
     */
    public function setWebApp($webApp)
    {
        $this->webApp = $webApp;
    }

    /**
     * @return LoginUrl|null
     */
    public function getLoginUrl()
    {
        return $this->loginUrl;
    }

    /**
     * @param LoginUrl|null $loginUrl
     * @return void
     */
    public function setLoginUrl($loginUrl)
    {
        $this->loginUrl = $loginUrl;
    }

    /**
     * @return string|null
     */
    public function getSwitchInlineQuery()
    {
        return $this->switchInlineQuery;
    }

    /**
     * @param string|null $switchInlineQuery
     * @return void
     */
    public function setSwitchInlineQuery($switchInlineQuery)
    {
        $this->switchInlineQuery = $switchInlineQuery;
    }

    /**
     * @return string|null
     */
    public function getSwitchInlineQueryCurrentChat()
    {
        return $this->switchInlineQueryCurrentChat;
    }

    /**
     * @param string|null $switchInlineQueryCurrentChat
     * @return void
     */
    public function setSwitchInlineQueryCurrentChat($switchInlineQueryCurrentChat)
    {
        $this->switchInlineQueryCurrentChat = $switchInlineQueryCurrentChat;
    }

    /**
     * @return SwitchInlineQueryChosenChat|null
     */
    public function getSwitchInlineQueryChosenChat()
    {
        return $this->switchInlineQueryChosenChat;
    }

    /**
     * @param SwitchInlineQueryChosenChat|null $switchInlineQueryChosenChat
     * @return void
     */
    public function setSwitchInlineQueryChosenChat($switchInlineQueryChosenChat)
    {
        $this->switchInlineQueryChosenChat = $switchInlineQueryChosenChat;
    }

    /**
     * @return CopyTextButton|null
     */
    public function getCopyText()
    {
        return $this->copyText;
    }

    /**
     * @param CopyTextButton|null $copyText
     * @return void
     */
    public function setCopyText($copyText)
    {
        $this->copyText = $copyText;
    }

    /**
     * @return DisabledButton|null
     */
    public function getDisabled()
    {
        return $this->disabled;
    }

    /**
     * @param DisabledButton|null $disabled
     * @return void
     */
    public function setDisabled($disabled)
    {
        $this->disabled = $disabled;
    }
}
