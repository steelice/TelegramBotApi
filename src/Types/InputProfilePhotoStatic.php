<?php

namespace TelegramBot\Api\Types;

/**
 * Class InputProfilePhotoStatic
 * A static profile photo in the .JPG format.
 *
 * @package TelegramBot\Api\Types
 */
class InputProfilePhotoStatic extends InputProfilePhoto
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'photo'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'photo' => true,
    ];

    /**
     * Type of the profile photo, must be static
     *
     * @var string
     */
    protected $type = 'static';

    /**
     * The static profile photo. Profile photos can't be reused and can only be uploaded as a new file,
     * so you can pass "attach://<file_attach_name>" if the photo was uploaded using multipart/form-data
     * under <file_attach_name>.
     *
     * @var string
     */
    protected $photo;

    /**
     * @param string|null $photo "attach://<file_attach_name>" reference to the uploaded photo
     */
    public function __construct($photo = null)
    {
        if (null !== $photo) {
            $this->photo = $photo;
        }
    }

    /**
     * @return string
     */
    public function getPhoto()
    {
        return $this->photo;
    }

    /**
     * @param string $photo
     * @return void
     */
    public function setPhoto($photo)
    {
        $this->photo = $photo;
    }
}
