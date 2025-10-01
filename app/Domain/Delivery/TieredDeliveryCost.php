<?php
declare(strict_types=1);

namespace App\Domain\Delivery;

final class TieredDeliveryCost implements DeliveryCostStrategy
{
    public function __construct(
        private readonly int $underFiftyCents = 495,
        private readonly int $underNinetyCents = 295,
        private readonly int $freeThresholdCents = 9000
    ) {}

    public function calculateDeliveryCost(int $subtotalCents): int
    {
        if ($subtotalCents >= $freeThresholdCents = $this->freeThresholdCents) {
            return 0;
        }
        if ($subtotalCents < 5000) {
            return $this->underFiftyCents;
        }
        return $this->underNinetyCents;
    }
}



