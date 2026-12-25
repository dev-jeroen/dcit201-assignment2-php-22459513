<?php
// Jeroen Nii Atchere Cobblah | 22459513 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/MobileMoneyPayment.php';
require_once __DIR__ . '/BankTransferPayment.php';
require_once __DIR__ . '/checkout.php';

$amount = 200.00;
$methods = [
    new CashPayment(),
    new CardPayment('4242'),
    new MobileMoneyPayment(Network::MTN, '0241234567'),
    new BankTransferPayment('CalBank', 'CAL-22459513'),
];

$result = checkout($amount, $methods);

foreach ($result['receipts'] as $receipt) {
    echo $receipt . "\n";
}
echo sprintf("Total fees on GHS %.2f: GHS %.2f\n", $amount, $result['totalFees']);

try {
    new MobileMoneyPayment(Network::TELECEL, '12345');
} catch (Throwable $e) {
    echo 'Invalid MoMo rejected: ' . $e->getMessage() . "\n";
}