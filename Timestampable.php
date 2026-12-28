<?php
declare(strict_types=1);

// Name: Rosa Adzo Mifetu Apaloo
// Student ID: 22447940
// Question: 4 - Abstraction

trait Timestampable
{
    protected function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}

