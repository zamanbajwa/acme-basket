<?php
namespace Acme\Pricing\Offers;


use Acme\Domain\Basket;
use Acme\Domain\Contracts\Offer;
use Acme\Domain\Money;


final class BuyXGetYHalfPrice implements Offer
{
    public function __construct(private readonly string $sku)
    {
    }


    public function discount(Basket $basket): Money
    {
        $qty = $basket->quantityOf($this->sku);
        if ($qty < 2)
            return Money::fromCents(0);


        $pairs = intdiv($qty, 2);
        $unit = null;
        foreach ($basket->items() as $li) {
            if ($li->product->code === $this->sku) {
                $unit = $li->product->price;
                break;
            }
        }
        if ($unit === null)
            return Money::fromCents(0);


        $perPair = $unit->divHalfUp(2);
        return $perPair->mul($pairs);
    }
}