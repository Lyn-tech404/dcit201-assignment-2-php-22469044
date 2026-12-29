<?php
declare(strict_types=1);

//Name: Aillyn Obeng Ansong - ID: 22469044

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
    }

    public function getName(): string
    {
        $lastFour = substr($this->cardNumber, -4);
        return "Card (**** {$lastFour})";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}
