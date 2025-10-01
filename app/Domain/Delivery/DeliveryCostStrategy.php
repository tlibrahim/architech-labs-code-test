<?php
declare(strict_types=1);

namespace App\Domain\Delivery;

interface DeliveryCostStrategy
{
    /**
     * @param int $subtotalCents
     * @return int Delivery cost in cents
     */
    public function calculateDeliveryCost(int $subtotalCents): int;
}



