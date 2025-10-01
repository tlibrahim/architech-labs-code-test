# Acme Widget Co – Basket POC (PHP)

This is a framework-backed but domain-centric proof-of-concept that models Acme Widget Co's basket with:
- Products: R01 ($32.95), G01 ($24.95), B01 ($7.95)
- Tiered delivery costs ($4.95 < $50, $2.95 < $90, free ≥ $90)
- Offer strategy: buy one red widget, get the second half price

The core logic is framework-agnostic and tested; a small HTTP API and CLI exist for convenience.

## Requirements
- Docker & Docker Compose

## Quick start

```bash
docker compose up -d --build
# migrate and seed
docker exec -u www-data thrivecart-app php artisan migrate --force
docker exec -u www-data thrivecart-app php artisan db:seed --force

# HTTP API
curl 'http://localhost:8000/api/basket/total?items=R01,G01'

# CLI
docker exec -u www-data thrivecart-app php artisan basket:total R01,G01
```

## Domain overview
- `App\Domain\Product`: immutable value object, price in cents (int)
- `App\Domain\Contracts\Catalog`: small interface to fetch products by code
- `App\Domain\ProductCatalog`: in-memory catalog over a list of `Product`
- `App\Domain\Delivery\DeliveryCostStrategy` + `TieredDeliveryCost`: strategy for delivery
- `App\Domain\Offer\OfferStrategy` + `RedWidgetSecondHalfPrice`: strategy for discounts
- `App\Domain\Basket`: aggregates items, applies offers and delivery strategies

## Infrastructure
- MySQL 8 via Docker, seeded with products
- `ProductRepository` interface + `EloquentProductRepository` implementation maps DB rows to domain `Product`
- Bound in IoC via `AppServiceProvider`

## Testing
Run all tests:
```bash
docker exec -u www-data thrivecart-app ./vendor/bin/phpunit --testdox
```
Unit tests cover strategies and catalog; integration covers repository and controller flows. The four example baskets from the brief are tested.

## Static analysis
```bash
docker exec -u www-data thrivecart-app ./vendor/bin/phpstan analyse --no-progress
```
Configured at level 6 with Larastan.

## Assumptions
- Monetary values use integer cents for determinism and rounding control
- Offer applies per pair of red widgets; half-price rounded up via integer math
- Delivery cost thresholds computed on subtotal after discounts
- Unknown product codes throw a domain exception (catalog)


