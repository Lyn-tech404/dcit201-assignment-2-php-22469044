//Name: Aillyn Obeng Ansong - ID: 22469044
<?php

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
