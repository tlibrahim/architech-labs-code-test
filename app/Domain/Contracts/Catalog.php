<?php
declare(strict_types=1);

namespace App\Domain\Contracts;

use App\Domain\Product;

interface Catalog
{
    public function getByCode(string $code): Product;
}



