<?php
// Jeroen Nii Atchere Cobblah | 22459513 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $sku,
        string $name,
        float $price,
        protected int $warrantyMonths
    ) {
        parent::__construct($sku, $name, $price);
    }

    public function getWarrantyMonths(): int
    {
        return $this->warrantyMonths;
    }

    public function describe(): string
    {
        return parent::describe() . " ({$this->warrantyMonths}m warranty)";
    }
}