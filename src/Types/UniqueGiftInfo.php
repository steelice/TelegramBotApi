<?php

namespace TelegramBot\Api\Types;

use TelegramBot\Api\BaseType;
use TelegramBot\Api\TypeInterface;

class UniqueGiftInfo extends BaseType implements TypeInterface
{
    protected static $requiredParams = ['gift', 'origin'];

    protected static $map = [
        'gift' => UniqueGift::class,
        'origin' => true,
        'text' => true,
        'entities' => ArrayOfMessageEntity::class,
        'is_private' => true,
        'owned_gift_id' => true,
        'transfer_star_count' => true,
    ];

    protected $gift;
    protected $origin;

    /**
     * Optional. Text of the message that was added to the gift
     *
     * @var string|null
     */
    protected $text;

    /**
     * Optional. Special entities that appear in the text
     *
     * @var MessageEntity[]|null
     */
    protected $entities;

    /**
     * Optional. True, if the sender and gift text are shown only to the gift receiver
     *
     * @var bool|null
     */
    protected $isPrivate;

    protected $ownedGiftId;
    protected $transferStarCount;

    public function getGift()
    {
        return $this->gift;
    }

    public function setGift($gift)
    {
        $this->gift = $gift;
    }

    public function getOrigin()
    {
        return $this->origin;
    }

    public function setOrigin($origin)
    {
        $this->origin = $origin;
    }

    /**
     * @return string|null
     */
    public function getText()
    {
        return $this->text;
    }

    /**
     * @param string|null $text
     * @return void
     */
    public function setText($text)
    {
        $this->text = $text;
    }

    /**
     * @return MessageEntity[]|null
     */
    public function getEntities()
    {
        return $this->entities;
    }

    /**
     * @param MessageEntity[]|null $entities
     * @return void
     */
    public function setEntities($entities)
    {
        $this->entities = $entities;
    }

    /**
     * @return bool|null
     */
    public function isPrivate()
    {
        return $this->isPrivate;
    }

    /**
     * @param bool|null $isPrivate
     * @return void
     */
    public function setIsPrivate($isPrivate)
    {
        $this->isPrivate = $isPrivate;
    }

    public function getOwnedGiftId()
    {
        return $this->ownedGiftId;
    }

    public function setOwnedGiftId($ownedGiftId)
    {
        $this->ownedGiftId = $ownedGiftId;
    }

    public function getTransferStarCount()
    {
        return $this->transferStarCount;
    }

    public function setTransferStarCount($transferStarCount)
    {
        $this->transferStarCount = $transferStarCount;
    }
}
