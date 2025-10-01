<?php
declare(strict_types=1);

namespace App\Domain\Contracts;

use App\Domain\Product;

interface ProductRepository
{
    /**
     * @return list<Product>
     */
    public function all(): array;

    public function getByCode(string $code): Product;
}



