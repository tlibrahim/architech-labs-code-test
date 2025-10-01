<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Domain\Basket;
use App\Domain\Delivery\TieredDeliveryCost;
use App\Domain\Offer\RedWidgetSecondHalfPrice;
use App\Domain\ProductCatalog;
use App\Domain\Contracts\ProductRepository;

class BasketTotalCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'basket:total {items : Comma separated product codes, e.g. R01,B01}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate basket total from product codes';

    /**
     * Execute the console command.
     */
    public function handle(ProductRepository $products):int
    {
        $itemsArg = (string) $this->argument('items');
        $codes = array_values(array_filter(array_map('trim', explode(',', $itemsArg)), fn ($c) => $c !== ''));

        $catalog = new ProductCatalog($products->all());
        $basket = new Basket($catalog, new TieredDeliveryCost(), [new RedWidgetSecondHalfPrice()]);

        foreach ($codes as $code) {
            $basket->add($code);
        }

        $this->info($basket->total());
        return Command::SUCCESS;
    }
}
