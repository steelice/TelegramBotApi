<?php

namespace TelegramBot\Api\Types;

/**
 * Class BotFullInfo
 * This object contains full information about the bot itself. Returned by getMe.
 *
 * It extends User so that code written against the User returned by getMe before Bot API 10.5 keeps working;
 * the fields a bot never has (last_name, language_code, is_premium, added_to_attachment_menu) are always null.
 *
 * @package TelegramBot\Api\Types
 */
class BotFullInfo extends User
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['id', 'first_name'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'id' => true,
        'is_bot' => true,
        'first_name' => true,
        'username' => true,
        'active_usernames' => true,
        'can_join_groups' => true,
        'can_read_all_group_messages' => true,
        'supports_guest_queries' => true,
        'supports_inline_queries' => true,
        'inline_query_placeholder' => true,
        'needs_inline_query_location' => true,
        'can_connect_to_business' => true,
        'has_main_web_app' => true,
        'has_topics_enabled' => true,
        'allows_users_to_create_topics' => true,
        'has_topic_sidebar' => true,
        'can_manage_bots' => true,
        'supports_join_request_queries' => true,
    ];

    /**
     * Optional. If non-empty, the list of all active usernames of the bot
     *
     * @var string[]|null
     */
    protected $activeUsernames;

    /**
     * True, if the bot can be added to groups
     *
     * @var bool|null
     */
    protected $canJoinGroups;

    /**
     * True, if privacy mode is disabled for the bot
     *
     * @var bool|null
     */
    protected $canReadAllGroupMessages;

    /**
     * True, if the bot supports guest queries from chats it is not a member of
     *
     * @var bool|null
     */
    protected $supportsGuestQueries;

    /**
     * True, if the bot supports inline queries
     *
     * @var bool|null
     */
    protected $supportsInlineQueries;

    /**
     * Optional. Placeholder for inline queries, which is shown in the input field after the bot's username;
     * omitted if the default placeholder is used
     *
     * @var string|null
     */
    protected $inlineQueryPlaceholder;

    /**
     * True, if the bot requests the location of the user with every inline query
     *
     * @var bool|null
     */
    protected $needsInlineQueryLocation;

    /**
     * True, if the bot can be connected to a user account to manage it
     *
     * @var bool|null
     */
    protected $canConnectToBusiness;

    /**
     * True, if the bot has a main Web App
     *
     * @var bool|null
     */
    protected $hasMainWebApp;

    /**
     * True, if the bot has forum topic mode enabled in private chats
     *
     * @var bool|null
     */
    protected $hasTopicsEnabled;

    /**
     * True, if the bot allows users to create and delete topics in private chats
     *
     * @var bool|null
     */
    protected $allowsUsersToCreateTopics;

    /**
     * True, if topics in private chats with the bot are shown in a sidebar
     *
     * @var bool|null
     */
    protected $hasTopicSidebar;

    /**
     * True, if other bots can be created to be controlled by the bot
     *
     * @var bool|null
     */
    protected $canManageBots;

    /**
     * True, if the bot supports join request queries and can be assigned to process them
     *
     * @var bool|null
     */
    protected $supportsJoinRequestQueries;

    /**
     * @return string[]|null
     */
    public function getActiveUsernames(): ?array
    {
        return $this->activeUsernames;
    }

    /**
     * @param string[]|null $activeUsernames
     */
    public function setActiveUsernames($activeUsernames): void
    {
        $this->activeUsernames = $activeUsernames;
    }

    public function getCanJoinGroups(): ?bool
    {
        return $this->canJoinGroups;
    }

    public function setCanJoinGroups($canJoinGroups): void
    {
        $this->canJoinGroups = $canJoinGroups;
    }

    public function getCanReadAllGroupMessages(): ?bool
    {
        return $this->canReadAllGroupMessages;
    }

    public function setCanReadAllGroupMessages($canReadAllGroupMessages): void
    {
        $this->canReadAllGroupMessages = $canReadAllGroupMessages;
    }

    public function getSupportsGuestQueries(): ?bool
    {
        return $this->supportsGuestQueries;
    }

    public function setSupportsGuestQueries($supportsGuestQueries): void
    {
        $this->supportsGuestQueries = $supportsGuestQueries;
    }

    public function getSupportsInlineQueries(): ?bool
    {
        return $this->supportsInlineQueries;
    }

    public function setSupportsInlineQueries($supportsInlineQueries): void
    {
        $this->supportsInlineQueries = $supportsInlineQueries;
    }

    public function getInlineQueryPlaceholder(): ?string
    {
        return $this->inlineQueryPlaceholder;
    }

    public function setInlineQueryPlaceholder($inlineQueryPlaceholder): void
    {
        $this->inlineQueryPlaceholder = $inlineQueryPlaceholder;
    }

    public function getNeedsInlineQueryLocation(): ?bool
    {
        return $this->needsInlineQueryLocation;
    }

    public function setNeedsInlineQueryLocation($needsInlineQueryLocation): void
    {
        $this->needsInlineQueryLocation = $needsInlineQueryLocation;
    }

    public function getCanConnectToBusiness(): ?bool
    {
        return $this->canConnectToBusiness;
    }

    public function setCanConnectToBusiness($canConnectToBusiness): void
    {
        $this->canConnectToBusiness = $canConnectToBusiness;
    }

    public function getHasMainWebApp(): ?bool
    {
        return $this->hasMainWebApp;
    }

    public function setHasMainWebApp($hasMainWebApp): void
    {
        $this->hasMainWebApp = $hasMainWebApp;
    }

    public function getHasTopicsEnabled(): ?bool
    {
        return $this->hasTopicsEnabled;
    }

    public function setHasTopicsEnabled($hasTopicsEnabled): void
    {
        $this->hasTopicsEnabled = $hasTopicsEnabled;
    }

    public function getAllowsUsersToCreateTopics(): ?bool
    {
        return $this->allowsUsersToCreateTopics;
    }

    public function setAllowsUsersToCreateTopics($allowsUsersToCreateTopics): void
    {
        $this->allowsUsersToCreateTopics = $allowsUsersToCreateTopics;
    }

    public function getHasTopicSidebar(): ?bool
    {
        return $this->hasTopicSidebar;
    }

    public function setHasTopicSidebar($hasTopicSidebar): void
    {
        $this->hasTopicSidebar = $hasTopicSidebar;
    }

    public function getCanManageBots(): ?bool
    {
        return $this->canManageBots;
    }

    public function setCanManageBots($canManageBots): void
    {
        $this->canManageBots = $canManageBots;
    }

    public function getSupportsJoinRequestQueries(): ?bool
    {
        return $this->supportsJoinRequestQueries;
    }

    public function setSupportsJoinRequestQueries($supportsJoinRequestQueries): void
    {
        $this->supportsJoinRequestQueries = $supportsJoinRequestQueries;
    }
}
