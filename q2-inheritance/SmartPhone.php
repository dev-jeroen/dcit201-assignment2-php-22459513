<?php
// Jeroen Nii Atchere Cobblah | 22459513 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $sku,
        string $name,
        float $price,
        int $warrantyMonths,
        private readonly string $os
    ) {
        parent::__construct($sku, $name, $price, $warrantyMonths);
    }

    public function getOs(): string
    {
        return $this->os;
    }

    public function summary(): string
    {
        // Protected $name is accessible via inheritance; private $sku is not.
        return "{$this->name} running {$this->os} ({$this->warrantyMonths}m warranty)";
    }
}