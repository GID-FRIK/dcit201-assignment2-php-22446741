
<?php
declare(strict_types=1);

/*
Name: Doku Terhoe Angelina
Student ID: 22446741
Question 3: Polymorphism
*/

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0[0-9]{9}$/', $phone)) {
            throw new InvalidArgumentException(
                "Phone number must be 10 digits starting with 0."
            );
        }
    }

    public function getName(): string
    {
        return "Mobile Money ({$this->network->value} - {$this->phone})";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
