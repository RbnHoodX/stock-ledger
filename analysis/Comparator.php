<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Warehouse.php';

/**
 * Compares bins and movement periods within a warehouse.
 *
 * Useful for reporting tools that need to highlight differences
 * between bins or movement ranges.
 */
class Comparator
{
    private Warehouse $warehouse;

    public function __construct(Warehouse $warehouse)
    {
        $this->warehouse = $warehouse;
    }

    /**
     * Compare two bins by current quantity.
     *
     * Returns a positive value if binA has more, negative if binB has more, zero if equal.
     */
    public function compareQuantity(string $binA, string $binB): int
    {
        $a = $this->warehouse->getBin($binA)->quantity();
        $b = $this->warehouse->getBin($binB)->quantity();
        return $a - $b;
    }

    /**
     * Return the bin name with the highest current quantity.
     */
    public function highestQuantityBin(): ?string
    {
        $best = null;
        $bestQty = PHP_INT_MIN;
        foreach ($this->warehouse->bins() as $bin) {
            if ($bin->quantity() > $bestQty) {
                $bestQty = $bin->quantity();
                $best = $bin->name();
            }
        }
        return $best;
    }

    /**
     * Return the bin name with the lowest current quantity.
     */
    public function lowestQuantityBin(): ?string
    {
        $best = null;
        $bestQty = PHP_INT_MAX;
        foreach ($this->warehouse->bins() as $bin) {
            if ($bin->quantity() < $bestQty) {
                $bestQty = $bin->quantity();
                $best = $bin->name();
            }
        }
        return $best;
    }

    /**
     * Check whether all bins have non-negative quantities.
     */
    public function allNonNegative(): bool
    {
        foreach ($this->warehouse->bins() as $bin) {
            if ($bin->quantity() < 0) {
                return false;
            }
        }
        return true;
    }

    /**
     * Return names of bins whose quantity is zero.
     *
     * @return string[]
     */
    public function emptyBins(): array
    {
        $result = [];
        foreach ($this->warehouse->bins() as $bin) {
            if ($bin->quantity() === 0) {
                $result[] = $bin->name();
            }
        }
        sort($result);
        return $result;
    }

    /**
     * Return names of bins whose quantity is negative.
     *
     * @return string[]
     */
    public function overdrawnBins(): array
    {
        $result = [];
        foreach ($this->warehouse->bins() as $bin) {
            if ($bin->quantity() < 0) {
                $result[] = $bin->name();
            }
        }
        sort($result);
        return $result;
    }

    /**
     * Compute total system inventory across all bins.
     */
    public function totalInventory(): int
    {
        $total = 0;
        foreach ($this->warehouse->bins() as $bin) {
            $total += $bin->quantity();
        }
        return $total;
    }
}
