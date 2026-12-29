<?php
declare(strict_types=1);

//Name: Aillyn Obeng Ansong - ID: 22469044

require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
