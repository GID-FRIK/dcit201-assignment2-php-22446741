
<?php
declare(strict_types=1);

/*
Name: Doku Terhoe Angelina
Student ID: 22446741
Question 3: Polymorphism
*/

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
        if (!preg_match('/^[0-9]{12,19}$/', $cardNumber)) {
            throw new InvalidArgumentException(
                "Invalid card number."
            );
        }
    }

    public function getName(): string
    {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
