<?php
declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Product as EloquentProduct;
use App\Repositories\EloquentProductRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class EloquentProductRepositoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_returns_domain_products(): void
    {
        EloquentProduct::query()->insert([
            ['code' => 'R01', 'name' => 'Red Widget', 'price_cents' => 3295, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'G01', 'name' => 'Green Widget', 'price_cents' => 2495, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $repo = new EloquentProductRepository();
        $all = $repo->all();

        $this->assertCount(2, $all);
        $codes = array_map(fn($p) => $p->getCode(), $all);
        $this->assertContains('R01', $codes);
        $this->assertContains('G01', $codes);
    }
}


