<?php
declare(strict_types=1);

// Name: Rosa Adzo Mifetu Apaloo
// Student ID: 22447940
// Question: 3 - Polymorphism

class MobileMoney implements PaymentMethod
{
    public function __construct(private Network $network, private string $phone)
    {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException('Phone number must be 10 digits and start with 0.');
        }
    }

    public function getName(): string
    {
        return $this->network->value . ' Mobile Money (' . $this->phone . ')';
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}

