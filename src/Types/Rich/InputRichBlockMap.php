<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\Types\Location;

/**
 * Class InputRichBlockMap
 * A block with a map, corresponding to the custom HTML tag <tg-map>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class InputRichBlockMap extends InputRichBlock
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'location'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'location' => Location::class,
        'zoom' => true,
        'width' => true,
        'height' => true,
        'caption' => RichBlockCaption::class,
    ];

    /**
     * Type of the block, always “map”
     *
     * @var string
     */
    protected $type = 'map';

    /**
     * Location of the center of the map
     *
     * @var Location
     */
    protected $location;

    /**
     * Optional. Map zoom level; 0-24
     *
     * @var int|null
     */
    protected $zoom;

    /**
     * Optional. Map width; 0-10000
     *
     * @var int|null
     */
    protected $width;

    /**
     * Optional. Map height; 0-10000
     *
     * @var int|null
     */
    protected $height;

    /**
     * Optional. Caption of the block
     *
     * @var RichBlockCaption|null
     */
    protected $caption;

    /**
     * @param Location|null $location
     * @param int|null $zoom
     * @param int|null $width
     * @param int|null $height
     * @param RichBlockCaption|null $caption
     */
    public function __construct($location = null, $zoom = null, $width = null, $height = null, $caption = null)
    {
        if (null !== $location) {
            $this->location = $location;
        }

        $this->zoom = $zoom;
        $this->width = $width;
        $this->height = $height;
        $this->caption = $caption;
    }

    /**
     * @return Location
     */
    public function getLocation()
    {
        return $this->location;
    }

    /**
     * @param Location $location
     * @return void
     */
    public function setLocation($location)
    {
        $this->location = $location;
    }

    /**
     * @return int|null
     */
    public function getZoom()
    {
        return $this->zoom;
    }

    /**
     * @param int|null $zoom
     * @return void
     */
    public function setZoom($zoom)
    {
        $this->zoom = $zoom;
    }

    /**
     * @return int|null
     */
    public function getWidth()
    {
        return $this->width;
    }

    /**
     * @param int|null $width
     * @return void
     */
    public function setWidth($width)
    {
        $this->width = $width;
    }

    /**
     * @return int|null
     */
    public function getHeight()
    {
        return $this->height;
    }

    /**
     * @param int|null $height
     * @return void
     */
    public function setHeight($height)
    {
        $this->height = $height;
    }

    /**
     * @return RichBlockCaption|null
     */
    public function getCaption()
    {
        return $this->caption;
    }

    /**
     * @param RichBlockCaption|null $caption
     * @return void
     */
    public function setCaption($caption)
    {
        $this->caption = $caption;
    }
}
