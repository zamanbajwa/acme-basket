<?php
namespace Acme\Domain;

use Acme\Domain\Product;
use Acme\Domain\Money;


final class LineItem
{
    public function __construct(public readonly Product $product, public int $qty = 1)
    {
    }


    public function extend(): void
    {
        $this->qty++;
    }


    public function baseTotal(): Money
    {
        return $this->product->price->mul($this->qty);
    }
}