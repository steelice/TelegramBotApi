<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class ArrayOfArrayOfRichBlockTableCell
 *
 * @package TelegramBot\Api\Types\Rich
 */
abstract class ArrayOfArrayOfRichBlockTableCell
{
    /**
     * @param array $data
     * @return RichBlockTableCell[][]
     */
    public static function fromResponse($data)
    {
        $result = [];

        foreach ($data as $row) {
            $cells = [];
            foreach ($row as $cell) {
                $cells[] = RichBlockTableCell::fromResponse($cell);
            }
            $result[] = $cells;
        }

        return $result;
    }
}
