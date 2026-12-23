<?php
declare(strict_types=1);

// Name: John Fofie Junior | Student ID: 22494580 | Question 4

interface Exportable
{
    public function export(): string;

    public function getFileExtension(): string;
}
