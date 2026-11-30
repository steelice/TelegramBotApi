<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class RichTextMathematicalExpression
 * A mathematical expression.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichTextMathematicalExpression extends RichText
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'expression'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'expression' => true,
    ];

    /**
     * Type of the rich text, always “mathematical_expression”
     *
     * @var string
     */
    protected $type = 'mathematical_expression';

    /**
     * The expression in LaTeX format
     *
     * @var string
     */
    protected $expression;

    /**
     * @param string|null $expression
     */
    public function __construct($expression = null)
    {
        if (null !== $expression) {
            $this->expression = $expression;
        }
    }

    /**
     * @return string
     */
    public function getExpression()
    {
        return $this->expression;
    }

    /**
     * @param string $expression
     * @return void
     */
    public function setExpression($expression)
    {
        $this->expression = $expression;
    }
}
