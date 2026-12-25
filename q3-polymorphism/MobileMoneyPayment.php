<?php
// Jeroen Nii Atchere Cobblah | 22459513 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';

final class MobileMoneyPayment implements PaymentMethod
{
    private readonly string $phone;

    public function __construct(
        private readonly Network $network,
        string $phone
    ) {
        $normalized = preg_replace('/\D/', '', $phone) ?? '';
        if (!preg_match('/^0\d{9}$/', $normalized)) {
            throw new InvalidArgumentException('Mobile money phone must be 10 digits starting with 0.');
        }

        $this->phone = $normalized;
    }

    public function pay(float $amount): string
    {
        return sprintf(
            'Paid GHS %.2f via %s MoMo (%s).',
            $amount,
            $this->network->value,
            $this->phone
        );
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.015, 2);
    }

    public function getLabel(): string
    {
        return "{$this->network->value} MoMo ({$this->phone})";
    }
}