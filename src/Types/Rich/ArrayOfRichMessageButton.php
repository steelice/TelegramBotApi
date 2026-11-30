<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class ArrayOfRichMessageButton
 *
 * @package TelegramBot\Api\Types\Rich
 */
abstract class ArrayOfRichMessageButton
{
    /**
     * @param array $data
     * @return RichMessageButton[]
     */
    public static function fromResponse($data)
    {
        $result = [];

        foreach ($data as $item) {
            $result[] = RichMessageButton::fromResponse($item);
        }

        return $result;
    }
}
