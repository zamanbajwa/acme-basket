<?php
namespace Acme\Services;


use Acme\Domain\Basket;
use Acme\Domain\Contracts\DeliveryRule;
use Acme\Domain\Contracts\Offer;
use Acme\Domain\Money;


final class Totaller
{
    public function __construct(private readonly array $offers, private readonly DeliveryRule $delivery)
    {
    }


    public function total(Basket $basket): Money
    {
        $subtotal = $basket->subtotal();


        $discount = Money::fromCents(0);
        foreach ($this->offers as $o) {
            $discount = $discount->add($o->discount($basket));
        }


        $net = $subtotal->sub($discount);
        $deliveryFee = $this->delivery->fee($net);


        return $net->add($deliveryFee);
    }
}