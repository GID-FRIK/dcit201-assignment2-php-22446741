
<?php
declare(strict_types=1);

/*
Name: Doku Terhoe Angelina
Student ID: 22446741
Question 3: Polymorphism
*/

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
