<?php
declare(strict_types=1);

namespace Tests\Feature;

use App\Domain\Basket;
use App\Domain\Delivery\TieredDeliveryCost;
use App\Domain\Offer\RedWidgetSecondHalfPrice;
use App\Domain\Product;
use App\Domain\ProductCatalog;
use PHPUnit\Framework\TestCase;

final class BasketTest extends TestCase
{
    private function catalog(): ProductCatalog
    {
        return new ProductCatalog([
            new Product('R01', 'Red Widget', 3295),
            new Product('G01', 'Green Widget', 2495),
            new Product('B01', 'Blue Widget', 795),
        ]);
    }

    private function basket(): Basket
    {
        return new Basket(
            $this->catalog(),
            new TieredDeliveryCost(),
            [new RedWidgetSecondHalfPrice()]
        );
    }

    public function test_example_b01_g01(): void
    {
        $basket = $this->basket();
        $basket->add('B01');
        $basket->add('G01');
        self::assertSame('$37.85', $basket->total());
    }

    public function test_example_r01_r01(): void
    {
        $basket = $this->basket();
        $basket->add('R01');
        $basket->add('R01');
        self::assertSame('$54.37', $basket->total());
    }

    public function test_example_r01_g01(): void
    {
        $basket = $this->basket();
        $basket->add('R01');
        $basket->add('G01');
        self::assertSame('$60.85', $basket->total());
    }

    public function test_example_b01_b01_r01_r01_r01(): void
    {
        $basket = $this->basket();
        $basket->add('B01');
        $basket->add('B01');
        $basket->add('R01');
        $basket->add('R01');
        $basket->add('R01');
        self::assertSame('$98.27', $basket->total());
    }
}



