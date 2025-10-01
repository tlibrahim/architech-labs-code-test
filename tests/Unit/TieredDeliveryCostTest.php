<?php
declare(strict_types=1);

namespace Tests\Unit;

use App\Domain\Delivery\TieredDeliveryCost;
use PHPUnit\Framework\TestCase;

final class TieredDeliveryCostTest extends TestCase
{
    public function test_under_50_costs_4_95(): void
    {
        $strategy = new TieredDeliveryCost();
        $this->assertSame(495, $strategy->calculateDeliveryCost(4999));
    }

    public function test_under_90_costs_2_95(): void
    {
        $strategy = new TieredDeliveryCost();
        $this->assertSame(295, $strategy->calculateDeliveryCost(5000));
        $this->assertSame(295, $strategy->calculateDeliveryCost(8999));
    }

    public function test_90_or_more_is_free(): void
    {
        $strategy = new TieredDeliveryCost();
        $this->assertSame(0, $strategy->calculateDeliveryCost(9000));
        $this->assertSame(0, $strategy->calculateDeliveryCost(12000));
    }
}


