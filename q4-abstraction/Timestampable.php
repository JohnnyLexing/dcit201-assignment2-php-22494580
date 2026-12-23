<?php
declare(strict_types=1);

// Name: John Fofie Junior | Student ID: 22494580 | Question 4

trait Timestampable
{
    protected function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}
