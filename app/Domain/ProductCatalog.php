<?php
declare(strict_types=1);

namespace App\Domain;

use InvalidArgumentException;
use App\Domain\Contracts\Catalog;

final class ProductCatalog implements Catalog
{
    /** @var array<string, Product> */
    private array $productsByCode = [];

    /**
     * @param list<Product> $products
     */
    public function __construct(array $products)
    {
        foreach ($products as $product) {
            $this->productsByCode[$product->getCode()] = $product;
        }
    }

    public function getByCode(string $code): Product
    {
        if (!isset($this->productsByCode[$code])) {
            throw new InvalidArgumentException("Unknown product code: {$code}");
        }
        return $this->productsByCode[$code];
    }
}


