<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Warehouse.php';

/**
 * Groups bins by kind and provides aggregate queries.
 *
 * Useful for reporting on supply vs demand vs transit
 * categories without manually filtering bins.
 */
class BinGroup
{
    private Warehouse $warehouse;

    public function __construct(Warehouse $warehouse)
    {
        $this->warehouse = $warehouse;
    }

    /**
     * Return all bins of a specific kind.
     *
     * @return Bin[]
     */
    public function ofKind(string $kind): array
    {
        $result = [];
        foreach ($this->warehouse->bins() as $bin) {
            if ($bin->kind() === $kind) {
                $result[] = $bin;
            }
        }
        return $result;
    }

    /**
     * Count how many bins exist per kind.
     *
     * @return array<string, int>
     */
    public function countByKind(): array
    {
        $counts = [];
        foreach ($this->warehouse->bins() as $bin) {
            $k = $bin->kind();
            $counts[$k] = ($counts[$k] ?? 0) + 1;
        }
        ksort($counts);
        return $counts;
    }

    /**
     * Sum quantities across all bins of a given kind.
     */
    public function totalQuantityByKind(string $kind): int
    {
        $total = 0;
        foreach ($this->ofKind($kind) as $bin) {
            $total += $bin->quantity();
        }
        return $total;
    }

    /**
     * Return bin names grouped by kind.
     *
     * @return array<string, string[]>
     */
    public function namesByKind(): array
    {
        $groups = [];
        foreach ($this->warehouse->bins() as $bin) {
            $k = $bin->kind();
            if (!isset($groups[$k])) {
                $groups[$k] = [];
            }
            $groups[$k][] = $bin->name();
        }
        foreach ($groups as &$names) {
            sort($names);
        }
        ksort($groups);
        return $groups;
    }

    /**
     * Check if a kind has any bins with negative quantity.
     */
    public function hasOverdrawnBins(string $kind): bool
    {
        foreach ($this->ofKind($kind) as $bin) {
            if ($bin->quantity() < 0) {
                return true;
            }
        }
        return false;
    }

    /**
     * Return the distinct kinds present in the warehouse.
     *
     * @return string[]
     */
    public function distinctKinds(): array
    {
        $kinds = [];
        foreach ($this->warehouse->bins() as $bin) {
            $kinds[$bin->kind()] = true;
        }
        $result = array_keys($kinds);
        sort($result);
        return $result;
    }
}
