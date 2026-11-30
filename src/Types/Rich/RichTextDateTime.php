<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class RichTextDateTime
 * Formatted date and time.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichTextDateTime extends RichText
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'text', 'unix_time', 'date_time_format'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'text' => RichText::class,
        'unix_time' => true,
        'date_time_format' => true,
    ];

    /**
     * Type of the rich text, always “date_time”
     *
     * @var string
     */
    protected $type = 'date_time';

    /**
     * The text
     *
     * @var string|array|RichText
     */
    protected $text;

    /**
     * The Unix time associated with the entity
     *
     * @var int
     */
    protected $unixTime;

    /**
     * The string that defines the formatting of the date and time
     *
     * @var string
     */
    protected $dateTimeFormat;

    /**
     * @param string|array|RichText|null $text
     * @param int|null $unixTime
     * @param string|null $dateTimeFormat
     */
    public function __construct($text = null, $unixTime = null, $dateTimeFormat = null)
    {
        if (null !== $text) {
            $this->text = $text;
        }

        if (null !== $unixTime) {
            $this->unixTime = $unixTime;
        }

        if (null !== $dateTimeFormat) {
            $this->dateTimeFormat = $dateTimeFormat;
        }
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
     * @return int
     */
    public function getUnixTime()
    {
        return $this->unixTime;
    }

    /**
     * @param int $unixTime
     * @return void
     */
    public function setUnixTime($unixTime)
    {
        $this->unixTime = $unixTime;
    }

    /**
     * @return string
     */
    public function getDateTimeFormat()
    {
        return $this->dateTimeFormat;
    }

    /**
     * @param string $dateTimeFormat
     * @return void
     */
    public function setDateTimeFormat($dateTimeFormat)
    {
        $this->dateTimeFormat = $dateTimeFormat;
    }
}
