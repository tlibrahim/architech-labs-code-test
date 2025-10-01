<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Basket;
use App\Domain\Delivery\TieredDeliveryCost;
use App\Domain\Offer\RedWidgetSecondHalfPrice;
use App\Domain\ProductCatalog;
use App\Domain\Contracts\ProductRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

final class BasketController extends Controller
{
    public function __construct(private readonly ProductRepository $products) {}

    public function total(Request $request): JsonResponse
    {
        $itemsParam = (string) $request->query('items', '');
        $codes = array_values(array_filter(array_map('trim', explode(',', $itemsParam)), function ($code): bool {
            return $code !== '';
        }));

        $catalog = new ProductCatalog($this->products->all());

        $basket = new Basket($catalog, new TieredDeliveryCost(), [new RedWidgetSecondHalfPrice()]);
        foreach ($codes as $code) {
            $basket->add($code);
        }

        return response()->json([
            'items' => $codes,
            'total' => $basket->total(),
        ]);
    }
}




