<?php
// Jeroen Nii Atchere Cobblah | 22459513 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

final class CashPayment implements PaymentMethod
{
    public function pay(float $amount): string
    {
        return sprintf('Paid GHS %.2f in cash.', $amount);
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }

    public function getLabel(): string
    {
        return 'Cash';
    }
}