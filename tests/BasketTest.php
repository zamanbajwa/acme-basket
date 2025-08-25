<?php
declare(strict_types=1);
use PHPUnit\Framework\TestCase;
use Acme\Domain\{Money, Product, Catalog, Basket};
use Acme\Pricing\Offers\BuyXGetYHalfPrice;
use Acme\Pricing\Delivery\TieredDeliveryRule;
use Acme\Services\Totaller;


final class BasketTest extends TestCase
{
    private function makeEnv(): array
    {
        $catalog = new Catalog([
            new Product('R01', 'Red Widget', Money::fromFloat(32.95)),
            new Product('G01', 'Green Widget', Money::fromFloat(24.95)),
            new Product('B01', 'Blue Widget', Money::fromFloat(7.95)),
        ]);
        $offers = [new BuyXGetYHalfPrice('R01')];
        $delivery = new TieredDeliveryRule([
            ['threshold' => Money::fromFloat(50.00), 'fee' => Money::fromFloat(4.95)],
            ['threshold' => Money::fromFloat(90.00), 'fee' => Money::fromFloat(2.95)],
        ], Money::fromFloat(90.00));
        return [$catalog, $offers, $delivery];
    }


    private function totalFor(array $codes): float
    {
        [$catalog, $offers, $delivery] = $this->makeEnv();
        $basket = new Basket();
        foreach ($codes as $code) {
            $basket->add($catalog->get($code));
        }
        $totaller = new Totaller($offers, $delivery);
        return $totaller->total($basket)->toFloat();
    }


    public function testExamples()
    {
        $this->assertEqualsWithDelta(37.85, $this->totalFor(['B01', 'G01']), 0.01);
        $this->assertEqualsWithDelta(54.37, $this->totalFor(['R01', 'R01']), 0.01);
        $this->assertEqualsWithDelta(60.85, $this->totalFor(['R01', 'G01']), 0.01);
        $this->assertEqualsWithDelta(98.27, $this->totalFor(['B01', 'B01', 'R01', 'R01', 'R01']), 0.01);
    }
}