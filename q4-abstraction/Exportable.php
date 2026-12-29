<?php
declare(strict_types=1);

/*
Name: Doku Terhoe Angelina
Student ID: 22446741
Question 4: Abstraction
*/

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}