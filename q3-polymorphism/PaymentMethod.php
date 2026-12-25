<?php
// Jeroen Nii Atchere Cobblah | 22459513 | Question 3
declare(strict_types=1);

interface PaymentMethod
{
    public function pay(float $amount): string;

    public function getFee(float $amount): float;

    public function getLabel(): string;
}