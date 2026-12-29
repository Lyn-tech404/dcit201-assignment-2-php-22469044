<?php
declare(strict_types=1);

//Name: Aillyn Obeng Ansong - ID: 22469044

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
