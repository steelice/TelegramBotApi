<?php

namespace TelegramBot\Api\Types;

use TelegramBot\Api\InvalidArgumentException;

abstract class ArrayOfReactionType
{
    /**
     * Decodes every reaction, including a kind this library does not know yet (it decodes to ReactionType).
     *
     * @param array $data
     * @return ReactionType[]
     * @throws InvalidArgumentException
     */
    public static function fromResponse($data)
    {
        $arrayOfReactionTypes = [];
        foreach ($data as $reactionTypeData) {
            $arrayOfReactionTypes[] = ReactionType::fromResponse($reactionTypeData);
        }

        return $arrayOfReactionTypes;
    }
}
