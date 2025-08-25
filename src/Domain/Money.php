<?php
namespace Acme\Domain;


final class Money
{
    private int $cents;


    private function __construct(int $cents)
    {
        $this->cents = $cents;
    }


    public static function fromFloat(float $amount): self
    {
        $cents = (int) floor($amount * 100 + 0.5);
        return new self($cents);
    }


    public static function fromCents(int $cents): self
    {
        return new self($cents);
    }


    public function toFloat(): float
    {
        return $this->cents / 100.0;
    }


    public function format(string $currency = '$'): string
    {
        return sprintf('%s%.2f', $currency, $this->toFloat());
    }


    public function cents(): int
    {
        return $this->cents;
    }


    public function add(self $other): self
    {
        return new self($this->cents + $other->cents);
    }
    public function sub(self $other): self
    {
        return new self($this->cents - $other->cents);
    }
    public function mul(int $qty): self
    {
        return new self($this->cents * $qty);
    }


    public function divHalfUp(int $divisor): self
    {
        $raw = $this->cents / $divisor;
        $rounded = (int) floor($raw + 0.5);
        return new self($rounded);
    }


    public function lt(self $other): bool
    {
        return $this->cents < $other->cents;
    }
    public function gte(self $other): bool
    {
        return $this->cents >= $other->cents;
    }
}