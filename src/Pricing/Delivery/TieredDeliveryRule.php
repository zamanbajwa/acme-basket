<?php
namespace Acme\Pricing\Delivery;

use Acme\Domain\Contracts\DeliveryRule;
use Acme\Domain\Money;

final class TieredDeliveryRule implements DeliveryRule
{
    private array $tiers;
    private Money $freeThreshold;


    public function __construct(array $tiers, Money $freeThreshold)
    {
        usort($tiers, fn($a, $b) => $a['threshold']->cents() <=> $b['threshold']->cents());
        $this->tiers = $tiers;
        $this->freeThreshold = $freeThreshold;
    }


    public function fee(Money $netMerchandise): Money
    {
        if ($netMerchandise->gte($this->freeThreshold)) {
            return Money::fromCents(0);
        }
        foreach ($this->tiers as $t) {
            if ($netMerchandise->lt($t['threshold'])) {
                return $t['fee'];
            }
        }
        return $this->tiers[count($this->tiers) - 1]['fee'];
    }
}