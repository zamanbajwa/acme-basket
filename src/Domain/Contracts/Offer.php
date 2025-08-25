<?php
namespace Acme\Domain\Contracts;


use Acme\Domain\Basket;
use Acme\Domain\Money;


interface Offer
{
    public function discount(Basket $basket): Money;
}