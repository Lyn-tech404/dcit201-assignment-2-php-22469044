<?php
declare(strict_types=1);

//Name: Aillyn Obeng Ansong - ID: 22469044

require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        'Method: %s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f',
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4532015112830366'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.00;
$totalFees = 0.0;

echo "=== Checkout Summary (Amount: GHS 200.00) ===\n";
foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo sprintf("\nTotal of all fees: GHS %.2f\n\n", $totalFees);

try {
    $invalidMomo = new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo "Invalid Mobile Money rejected: " . $e->getMessage() . "\n";
}
