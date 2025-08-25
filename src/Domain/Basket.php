<?php
namespace Acme\Domain;

use Acme\Domain\LineItem;
use Acme\Domain\Money;
use Acme\Domain\Product;


final class Basket
{
    /** @var array<string,LineItem> */
    private array $items = [];

    public function add(Product $p): void
    {
        $code = $p->code;
        if (!isset($this->items[$code])) {
            $this->items[$code] = new LineItem($p, 1);
        } else {
            $this->items[$code]->extend();
        }
    }

    /** @return LineItem[] */
    public function items(): array
    {
        return array_values($this->items);
    }

    public function quantityOf(string $code): int
    {
        return $this->items[$code]->qty ?? 0;
    }

    public function subtotal(): Money
    {
        $sum = Money::fromCents(0);
        foreach ($this->items as $li) {
            $sum = $sum->add($li->baseTotal());
        }
        return $sum;
    }
}