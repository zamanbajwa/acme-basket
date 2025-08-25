<?php
namespace Acme\Domain;


use Acme\Domain\Money;


final class Product
{
    public function __construct(
        public readonly string $code,
        public readonly string $name,
        public readonly Money $price
    ) {
    }
}