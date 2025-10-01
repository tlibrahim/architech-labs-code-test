<?php
declare(strict_types=1);

namespace App\Domain;

final class Product
{
    public function __construct(
        private readonly string $code,
        private readonly string $name,
        private readonly int $priceCents
    ) {}

    public function getCode(): string
    {
        return $this->code;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPriceCents(): int
    {
        return $this->priceCents;
    }
}



