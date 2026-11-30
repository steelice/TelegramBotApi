<?php

namespace TelegramBot\Api\Types;

/**
 * Class InputProfilePhotoAnimated
 * An animated profile photo in the MPEG4 format.
 *
 * @package TelegramBot\Api\Types
 */
class InputProfilePhotoAnimated extends InputProfilePhoto
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'animation'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'animation' => true,
        'main_frame_timestamp' => true,
    ];

    /**
     * Type of the profile photo, must be animated
     *
     * @var string
     */
    protected $type = 'animated';

    /**
     * The animated profile photo. Profile photos can't be reused and can only be uploaded as a new file,
     * so you can pass "attach://<file_attach_name>" if the photo was uploaded using multipart/form-data
     * under <file_attach_name>.
     *
     * @var string
     */
    protected $animation;

    /**
     * Optional. Timestamp in seconds of the frame that will be used as the static profile photo. Defaults to 0.0.
     *
     * @var float|null
     */
    protected $mainFrameTimestamp;

    /**
     * @param string|null $animation "attach://<file_attach_name>" reference to the uploaded animation
     * @param float|null $mainFrameTimestamp Timestamp in seconds of the frame used as the static profile photo
     */
    public function __construct($animation = null, $mainFrameTimestamp = null)
    {
        if (null !== $animation) {
            $this->animation = $animation;
        }

        $this->mainFrameTimestamp = $mainFrameTimestamp;
    }

    /**
     * @return string
     */
    public function getAnimation()
    {
        return $this->animation;
    }

    /**
     * @param string $animation
     * @return void
     */
    public function setAnimation($animation)
    {
        $this->animation = $animation;
    }

    /**
     * @return float|null
     */
    public function getMainFrameTimestamp()
    {
        return $this->mainFrameTimestamp;
    }

    /**
     * @param float|null $mainFrameTimestamp
     * @return void
     */
    public function setMainFrameTimestamp($mainFrameTimestamp)
    {
        $this->mainFrameTimestamp = $mainFrameTimestamp;
    }
}
