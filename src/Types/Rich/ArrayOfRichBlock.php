<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class ArrayOfRichBlock
 *
 * @package TelegramBot\Api\Types\Rich
 */
abstract class ArrayOfRichBlock
{
    /**
     * @param array $data
     * @return RichBlock[]
     */
    public static function fromResponse($data)
    {
        $result = [];

        foreach ($data as $item) {
            $result[] = RichBlock::fromResponse($item);
        }

        return $result;
    }
}
