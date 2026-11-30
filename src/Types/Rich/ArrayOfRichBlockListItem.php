<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class ArrayOfRichBlockListItem
 *
 * @package TelegramBot\Api\Types\Rich
 */
abstract class ArrayOfRichBlockListItem
{
    /**
     * @param array $data
     * @return RichBlockListItem[]
     */
    public static function fromResponse($data)
    {
        $result = [];

        foreach ($data as $item) {
            $result[] = RichBlockListItem::fromResponse($item);
        }

        return $result;
    }
}
