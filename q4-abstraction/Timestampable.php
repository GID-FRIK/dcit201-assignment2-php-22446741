<?php
declare(strict_types=1);

/*
Name: Doku Terhoe Angelina
Student ID: 22446741
Question 4: Abstraction
*/

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}