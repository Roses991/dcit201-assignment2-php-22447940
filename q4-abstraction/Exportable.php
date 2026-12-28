<?php
declare(strict_types=1);

// Name: Rosa Adzo Mifetu Apaloo
// Student ID: 22447940
// Question: 4 - Abstraction

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

