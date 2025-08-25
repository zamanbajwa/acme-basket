<?php
namespace Acme\Domain\Contracts;


use Acme\Domain\Money;


interface DeliveryRule
{
    public function fee(Money $netMerchandise): Money;
}