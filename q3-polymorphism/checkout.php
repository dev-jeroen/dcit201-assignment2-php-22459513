<?php
// Jeroen Nii Atchere Cobblah | 22459513 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

/**
 * @param PaymentMethod[] $methods
 * @return array{totalFees: float, receipts: string[]}
 */
function checkout(float $amount, array $methods): array
{
    if ($amount <= 0.0) {
        throw new InvalidArgumentException('Checkout amount must be greater than zero.');
    }

    $totalFees = 0.0;
    $receipts = [];

    foreach ($methods as $method) {
        $fee = $method->getFee($amount);
        $totalFees = round($totalFees + $fee, 2);
        $receipts[] = sprintf(
            '[%s] %s (Fee: GHS %.2f)',
            $method->getLabel(),
            $method->pay($amount),
            $fee
        );
    }

    return [
        'totalFees' => $totalFees,
        'receipts' => $receipts,
    ];
}