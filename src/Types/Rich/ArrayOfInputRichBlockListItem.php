<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class ArrayOfInputRichBlockListItem
 *
 * @package TelegramBot\Api\Types\Rich
 */
abstract class ArrayOfInputRichBlockListItem
{
    /**
     * @param array $data
     * @return InputRichBlockListItem[]
     */
    public static function fromResponse($data)
    {
        $result = [];

        foreach ($data as $item) {
            $result[] = InputRichBlockListItem::fromResponse($item);
        }

        return $result;
    }
}
