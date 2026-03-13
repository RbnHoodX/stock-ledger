<?php

declare(strict_types=1);

/**
 * A storage bin that tracks its quantity from movement records.
 *
 * Quantity is always computed from movements -- never stored directly.
 * This guarantees the quantity is always consistent with the register.
 */
class Bin
{
    private string $name;
    private string $kind;
    /** @var Movement[] */
    private array $movements = [];

    public function __construct(string $name, string $kind = 'supply')
    {
        $this->name = $name;
        $this->kind = $kind;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function kind(): string
    {
        return $this->kind;
    }

    public function quantity(): int
    {
        $total = 0;
        foreach ($this->movements as $m) {
            if ($m->sourceBin() === $this) {
                $total -= $m->qty();
            } elseif ($m->destBin() === $this) {
                $total += $m->qty();
            }
        }
        return $total;
    }

    public function _addMovement(Movement $movement): void
    {
        $this->movements[] = $movement;
    }

    /** @return Movement[] */
    public function movements(): array
    {
        return $this->movements;
    }
}
