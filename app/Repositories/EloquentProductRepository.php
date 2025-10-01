<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Domain\Contracts\ProductRepository as DomainProductRepository;
use App\Domain\Product as DomainProduct;
use App\Models\Product as EloquentProduct;
use InvalidArgumentException;

final class EloquentProductRepository implements DomainProductRepository
{
    /**
     * @return list<DomainProduct>
     */
    public function all(): array
    {
        return EloquentProduct::query()
            ->orderBy('code')
            ->get()
            ->map(function (EloquentProduct $model): DomainProduct {
                return new DomainProduct(
                    $model->code,
                    $model->name,
                    (int) $model->price_cents
                );
            })
            ->all();
    }

    public function getByCode(string $code): DomainProduct
    {
        $model = EloquentProduct::query()->where('code', $code)->first();
        if ($model === null) {
            throw new InvalidArgumentException("Unknown product code: {$code}");
        }

        return new DomainProduct(
            $model->code,
            $model->name,
            (int) $model->price_cents
        );
    }
}



