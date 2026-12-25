<?php
// Jeroen Nii Atchere Cobblah | 22459513 | Question 2
declare(strict_types=1);

class Product
{
    private string $sku;
    protected string $name;
    protected float $price;

    public function __construct(string $sku, string $name, float $price)
    {
        if ($price < 0.0) {
            throw new InvalidArgumentException('Price cannot be negative.');
        }

        $this->sku = $sku;
        $this->name = $name;
        $this->price = $price;
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getDiscountedPrice(float $percent): float
    {
        if ($percent < 0.0 || $percent > 100.0) {
            throw new InvalidArgumentException('Discount percent must be between 0 and 100.');
        }

        return round($this->price * (1 - ($percent / 100)), 2);
    }

    public function describe(): string
    {
        return sprintf('%s [%s] - GHS %.2f', $this->name, $this->sku, $this->price);
    }
}