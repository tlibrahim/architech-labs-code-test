<?php
declare(strict_types=1);

namespace Tests\Unit;

use App\Domain\Offer\RedWidgetSecondHalfPrice;
use App\Domain\Product;
use PHPUnit\Framework\TestCase;

final class RedWidgetSecondHalfPriceTest extends TestCase
{
    public function test_no_discount_for_single_red(): void
    {
        $offer = new RedWidgetSecondHalfPrice();
        $products = [new Product('R01', 'Red Widget', 3295)];
        $this->assertSame(0, $offer->calculateDiscount($products));
    }

    public function test_half_price_discount_for_pair_of_reds(): void
    {
        $offer = new RedWidgetSecondHalfPrice();
        $products = [
            new Product('R01', 'Red Widget', 3295),
            new Product('R01', 'Red Widget', 3295),
        ];
        // half of 3295 (rounded up) = 1648
        $this->assertSame(1648, $offer->calculateDiscount($products));
    }

    public function test_multiple_pairs_apply_multiple_discounts(): void
    {
        $offer = new RedWidgetSecondHalfPrice();
        $products = [
            new Product('R01', 'Red Widget', 3295),
            new Product('R01', 'Red Widget', 3295),
            new Product('R01', 'Red Widget', 3295),
            new Product('R01', 'Red Widget', 3295),
        ];
        $this->assertSame(1648 * 2, $offer->calculateDiscount($products));
    }

    public function test_non_red_products_do_not_affect_discount(): void
    {
        $offer = new RedWidgetSecondHalfPrice();
        $products = [
            new Product('G01', 'Green Widget', 2495),
            new Product('B01', 'Blue Widget', 795),
        ];
        $this->assertSame(0, $offer->calculateDiscount($products));
    }
}


