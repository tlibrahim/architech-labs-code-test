<?php
declare(strict_types=1);

namespace App\Domain\Offer;

use App\Domain\Product;

interface OfferStrategy
{
    /**
     * @param list<Product> $products
     * @return int Discount in cents to subtract from subtotal
     */
    public function calculateDiscount(array $products): int;
}



