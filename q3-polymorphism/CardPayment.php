<?php
// Jeroen Nii Atchere Cobblah | 22459513 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

final class CardPayment implements PaymentMethod
{
    private readonly string $last4;

    public function __construct(string $last4)
    {
        if (!preg_match('/^\d{4}$/', $last4)) {
            throw new InvalidArgumentException('Card last4 must be exactly 4 digits.');
        }

        $this->last4 = $last4;
    }

    public function pay(float $amount): string
    {
        return sprintf('Paid GHS %.2f via card ending in %s.', $amount, $this->last4);
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }

    public function getLabel(): string
    {
        return "Card (*{$this->last4})";
    }
}