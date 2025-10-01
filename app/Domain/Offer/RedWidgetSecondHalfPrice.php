<?php
declare(strict_types=1);

namespace App\Domain\Offer;

use App\Domain\Product;

final class RedWidgetSecondHalfPrice implements OfferStrategy
{
    public function __construct(private readonly string $redCode = 'R01') {}

    /**
     * For every pair of red widgets, discount half of one red widget price (rounded up/down via integer math).
     * We calculate using cents and integer division for determinism.
     *
     * @param list<Product> $products
     */
    public function calculateDiscount(array $products): int
    {
        $redPriceCents = null;
        $redCount = 0;
        foreach ($products as $product) {
            if ($product->getCode() === $this->redCode) {
                $redCount++;
                $redPriceCents = $product->getPriceCents();
            }
        }
        if ($redCount < 2 || $redPriceCents === null) {
            return 0;
        }
        $pairs = intdiv($redCount, 2);
        // Half price per pair, rounding up to the nearest cent to match expected totals.
        $halfPrice = intdiv($redPriceCents + 1, 2);
        return $pairs * $halfPrice;
    }
}


