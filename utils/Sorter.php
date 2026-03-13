<?php

declare(strict_types=1);

/**
 * Sorting utilities for movements and bins.
 *
 * Provides reusable comparators for common ordering
 * requirements across reports and queries.
 */
class Sorter
{
    /**
     * Sort movements by id ascending.
     *
     * @param Movement[] $movements
     * @return Movement[]
     */
    public static function byId(array $movements): array
    {
        usort($movements, fn(Movement $a, Movement $b) => $a->id() - $b->id());
        return $movements;
    }

    /**
     * Sort movements by quantity descending.
     *
     * @param Movement[] $movements
     * @return Movement[]
     */
    public static function byQtyDesc(array $movements): array
    {
        usort($movements, fn(Movement $a, Movement $b) => $b->qty() - $a->qty());
        return $movements;
    }

    /**
     * Sort movements by quantity ascending.
     *
     * @param Movement[] $movements
     * @return Movement[]
     */
    public static function byQtyAsc(array $movements): array
    {
        usort($movements, fn(Movement $a, Movement $b) => $a->qty() - $b->qty());
        return $movements;
    }

    /**
     * Sort movements by memo alphabetically.
     *
     * @param Movement[] $movements
     * @return Movement[]
     */
    public static function byMemo(array $movements): array
    {
        usort($movements, fn(Movement $a, Movement $b) =>
            strcasecmp($a->memo(), $b->memo())
        );
        return $movements;
    }

    /**
     * Sort bins by name alphabetically.
     *
     * @param Bin[] $bins
     * @return Bin[]
     */
    public static function binsByName(array $bins): array
    {
        usort($bins, fn(Bin $a, Bin $b) =>
            strcasecmp($a->name(), $b->name())
        );
        return $bins;
    }

    /**
     * Sort bins by quantity descending.
     *
     * @param Bin[] $bins
     * @return Bin[]
     */
    public static function binsByQtyDesc(array $bins): array
    {
        usort($bins, fn(Bin $a, Bin $b) => $b->quantity() - $a->quantity());
        return $bins;
    }

    /**
     * Sort bins by kind, then by name within each kind.
     *
     * @param Bin[] $bins
     * @return Bin[]
     */
    public static function binsByKindThenName(array $bins): array
    {
        usort($bins, function (Bin $a, Bin $b) {
            $cmp = strcasecmp($a->kind(), $b->kind());
            if ($cmp !== 0) {
                return $cmp;
            }
            return strcasecmp($a->name(), $b->name());
        });
        return $bins;
    }
}
