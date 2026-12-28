<?php
declare(strict_types=1);

// Name: Rosa Adzo Mifetu Apaloo
// Student ID: 22447940
// Question: 3 - Polymorphism

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName) {}

    public function getName(): string
    {
        return 'Bank Transfer (' . $this->bankName . ')';
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}

