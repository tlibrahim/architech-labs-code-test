<?php
declare(strict_types=1);

namespace App\Domain;

use App\Domain\Delivery\DeliveryCostStrategy;
use App\Domain\Offer\OfferStrategy;
use App\Domain\Contracts\BasketInterface;
use App\Domain\Contracts\Catalog;

final class Basket implements BasketInterface
{
    /** @var list<Product> */
    private array $items = [];

    /** @param list<OfferStrategy> $offers */
    public function __construct(
        private readonly Catalog $catalog,
        private readonly DeliveryCostStrategy $deliveryCostStrategy,
        private readonly array $offers = []
    ) {}

    public function add(string $productCode): void
    {
        $this->items[] = $this->catalog->getByCode($productCode);
    }

    public function total(): string
    {
        $subtotalCents = 0;
        foreach ($this->items as $product) {
            $subtotalCents += $product->getPriceCents();
        }

        $discountCents = 0;
        foreach ($this->offers as $offer) {
            $discountCents += $offer->calculateDiscount($this->items);
        }

        $subtotalAfterDiscount = max(0, $subtotalCents - $discountCents);
        $deliveryCents = $this->deliveryCostStrategy->calculateDeliveryCost($subtotalAfterDiscount);
        $totalCents = $subtotalAfterDiscount + $deliveryCents;

        return self::formatMoney($totalCents);
    }

    private static function formatMoney(int $cents): string
    {
        $dollars = number_format($cents / 100, 2, '.', '');
        return '$' . $dollars;
    }
}


