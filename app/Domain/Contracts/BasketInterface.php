<?php
declare(strict_types=1);

namespace App\Domain\Contracts;

interface BasketInterface
{
    public function add(string $productCode): void;

    public function total(): string;
}



