<?php

namespace TelegramBot\Api\Types;

use TelegramBot\Api\BaseType;
use TelegramBot\Api\TypeInterface;

/**
 * Class InputProfilePhoto
 * This object describes a profile photo to set. Currently, it can be one of
 * InputProfilePhotoStatic, InputProfilePhotoAnimated.
 *
 * Profile photos can't be reused and can only be uploaded as a new file: pass "attach://<file_attach_name>"
 * as the file and upload the file itself under <file_attach_name> using multipart/form-data.
 *
 * @package TelegramBot\Api\Types
 */
abstract class InputProfilePhoto extends BaseType implements TypeInterface
{
    /**
     * Type of the profile photo
     *
     * @var string
     */
    protected $type;

    /**
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @param string $type
     * @return void
     */
    protected function setType($type)
    {
        $this->type = $type;
    }
}
