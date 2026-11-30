<?php

namespace TelegramBot\Api\Types\Rich;

/**
 * Class RichTextBankCardNumber
 * A text with a bank card number.
 *
 * @package TelegramBot\Api\Types\Rich
 */
class RichTextBankCardNumber extends RichText
{
    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $requiredParams = ['type', 'text', 'bank_card_number'];

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected static $map = [
        'type' => true,
        'text' => RichText::class,
        'bank_card_number' => true,
    ];

    /**
     * Type of the rich text, always “bank_card_number”
     *
     * @var string
     */
    protected $type = 'bank_card_number';

    /**
     * The text
     *
     * @var string|array|RichText
     */
    protected $text;

    /**
     * The bank card number
     *
     * @var string
     */
    protected $bankCardNumber;

    /**
     * @param string|array|RichText|null $text
     * @param string|null $bankCardNumber
     */
    public function __construct($text = null, $bankCardNumber = null)
    {
        if (null !== $text) {
            $this->text = $text;
        }

        if (null !== $bankCardNumber) {
            $this->bankCardNumber = $bankCardNumber;
        }
    }

    /**
     * @return string|array|RichText
     */
    public function getText()
    {
        return $this->text;
    }

    /**
     * @param string|array|RichText $text
     * @return void
     */
    public function setText($text)
    {
        $this->text = $text;
    }

    /**
     * @return string
     */
    public function getBankCardNumber()
    {
        return $this->bankCardNumber;
    }

    /**
     * @param string $bankCardNumber
     * @return void
     */
    public function setBankCardNumber($bankCardNumber)
    {
        $this->bankCardNumber = $bankCardNumber;
    }
}
