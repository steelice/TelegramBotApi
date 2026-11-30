<?php

namespace TelegramBot\Api\Types\Rich;

use TelegramBot\Api\Types\Location;

/**
 * Class RichBlockMap
 * A block with a map, corresponding to the custom HTML tag <tg-map>.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichBlockMap extends RichBlock
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'location', 'zoom', 'width', 'height'];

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
     * Map zoom level
     *
     * @var int
     */
    protected $zoom;

    /**
     * Expected width of the map
     *
     * @var int
     */
    protected $width;

    /**
     * Expected height of the map
     *
     * @var int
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

        if (null !== $zoom) {
            $this->zoom = $zoom;
        }

        if (null !== $width) {
            $this->width = $width;
        }

        if (null !== $height) {
            $this->height = $height;
        }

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
     * @return int
     */
    public function getZoom()
    {
        return $this->zoom;
    }

    /**
     * @param int $zoom
     * @return void
     */
    public function setZoom($zoom)
    {
        $this->zoom = $zoom;
    }

    /**
     * @return int
     */
    public function getWidth()
    {
        return $this->width;
    }

    /**
     * @param int $width
     * @return void
     */
    public function setWidth($width)
    {
        $this->width = $width;
    }

    /**
     * @return int
     */
    public function getHeight()
    {
        return $this->height;
    }

    /**
     * @param int $height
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
