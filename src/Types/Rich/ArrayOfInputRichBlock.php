<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class ArrayOfInputRichBlock
 *
 * @package TelegramBot\Api\Types\Rich
 */
abstract class ArrayOfInputRichBlock
{
    /**
     * @param array $data
     * @return InputRichBlock[]
     */
    public static function fromResponse($data)
    {
        $result = [];

        foreach ($data as $item) {
            $result[] = InputRichBlock::fromResponse($item);
        }

        return $result;
    }
}
