<?php
declare(strict_types=1);

namespace Tests\Unit;

use App\Domain\ProductCatalog;
use App\Domain\Product;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class ProductCatalogTest extends TestCase
{
    public function test_returns_product_by_code(): void
    {
        $catalog = new ProductCatalog([
            new Product('R01', 'Red Widget', 3295),
        ]);
        $product = $catalog->getByCode('R01');
        $this->assertSame('R01', $product->getCode());
        $this->assertSame('Red Widget', $product->getName());
        $this->assertSame(3295, $product->getPriceCents());
    }

    public function test_throws_for_unknown_code(): void
    {
        $catalog = new ProductCatalog([]);
        $this->expectException(InvalidArgumentException::class);
        $catalog->getByCode('NOPE');
    }
}


