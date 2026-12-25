<?php
// Jeroen Nii Atchere Cobblah | 22459513 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $sku,
        string $name,
        float $price,
        private readonly string $expiryDate
    ) {
        parent::__construct($sku, $name, $price);
    }

    public function getExpiryDate(): string
    {
        return $this->expiryDate;
    }

    public function describe(): string
    {
        return parent::describe() . " (expires {$this->expiryDate})";
    }
}