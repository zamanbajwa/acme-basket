<?php
namespace Acme\Domain;
use Acme\Domain\Product;

final class Catalog
{
    /** @var array<string,Product> */
    private array $byCode = [];


    /** @param Product[] $products */
    public function __construct(array $products)
    {
        foreach ($products as $p) {
            $this->byCode[$p->code] = $p;
        }
    }


    public function get(string $code): Product
    {
        if (!isset($this->byCode[$code])) {
            throw new \InvalidArgumentException("Unknown product code: {$code}");
        }
        return $this->byCode[$code];
    }
}