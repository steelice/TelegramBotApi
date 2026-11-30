<?php

namespace TelegramBot\Api\Types;

use TelegramBot\Api\InvalidArgumentException;

abstract class ArrayOfReactionCount
{
    /**
     * @param array $data
     * @return ReactionCount[]
     * @throws InvalidArgumentException
     */
    public static function fromResponse($data)
    {
        $arrayOfReactionCounts = [];
        foreach ($data as $reactionCountData) {
            $arrayOfReactionCounts[] = ReactionCount::fromResponse($reactionCountData);
        }

        return $arrayOfReactionCounts;
    }
}
