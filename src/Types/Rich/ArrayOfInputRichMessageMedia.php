<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class ArrayOfInputRichMessageMedia
 *
 * @package TelegramBot\Api\Types\Rich
 */
abstract class ArrayOfInputRichMessageMedia
{
    /**
     * @param array $data
     * @return InputRichMessageMedia[]
     */
    public static function fromResponse($data)
    {
        $result = [];

        foreach ($data as $item) {
            $result[] = InputRichMessageMedia::fromResponse($item);
        }

        return $result;
    }
}
