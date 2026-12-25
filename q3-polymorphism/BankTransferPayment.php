<?php
// Jeroen Nii Atchere Cobblah | 22459513 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

final class BankTransferPayment implements PaymentMethod
{
    public function __construct(
        private readonly string $bankName,
        private readonly string $accountRef
    ) {
        if (trim($this->bankName) === '' || trim($this->accountRef) === '') {
            throw new InvalidArgumentException('Bank name and account reference are required.');
        }
    }

    public function pay(float $amount): string
    {
        return sprintf(
            'Paid GHS %.2f via %s transfer (ref: %s).',
            $amount,
            $this->bankName,
            $this->accountRef
        );
    }

    public function getFee(float $amount): float
    {
        return 5.0;
    }

    public function getLabel(): string
    {
        return "{$this->bankName} Transfer";
    }
}