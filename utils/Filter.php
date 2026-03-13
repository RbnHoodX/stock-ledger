<?php

declare(strict_types=1);

/**
 * Filtering utilities for movements and bins.
 *
 * Provides predicate-based filtering helpers that complement
 * the Search class with more granular control.
 */
class Filter
{
    /**
     * Filter movements whose quantity is at least the given minimum.
     *
     * @param Movement[] $movements
     * @return Movement[]
     */
    public static function byMinQty(array $movements, int $min): array
    {
        return array_values(array_filter(
            $movements,
            fn(Movement $m) => $m->qty() >= $min
        ));
    }

    /**
     * Filter movements whose quantity does not exceed the given maximum.
     *
     * @param Movement[] $movements
     * @return Movement[]
     */
    public static function byMaxQty(array $movements, int $max): array
    {
        return array_values(array_filter(
            $movements,
            fn(Movement $m) => $m->qty() <= $max
        ));
    }

    /**
     * Filter movements within a quantity range (inclusive).
     *
     * @param Movement[] $movements
     * @return Movement[]
     */
    public static function byQtyRange(array $movements, int $min, int $max): array
    {
        return array_values(array_filter(
            $movements,
            fn(Movement $m) => $m->qty() >= $min && $m->qty() <= $max
        ));
    }

    /**
     * Filter movements that have a non-empty memo.
     *
     * @param Movement[] $movements
     * @return Movement[]
     */
    public static function withMemo(array $movements): array
    {
        return array_values(array_filter(
            $movements,
            fn(Movement $m) => trim($m->memo()) !== ''
        ));
    }

    /**
     * Filter movements that have no memo.
     *
     * @param Movement[] $movements
     * @return Movement[]
     */
    public static function withoutMemo(array $movements): array
    {
        return array_values(array_filter(
            $movements,
            fn(Movement $m) => trim($m->memo()) === ''
        ));
    }

    /**
     * Filter movements involving a specific bin (as source or dest).
     *
     * @param Movement[] $movements
     * @return Movement[]
     */
    public static function involvingBin(array $movements, Bin $bin): array
    {
        return array_values(array_filter(
            $movements,
            fn(Movement $m) => $m->sourceBin() === $bin || $m->destBin() === $bin
        ));
    }

    /**
     * Filter bins that have at least one movement.
     *
     * @param Bin[] $bins
     * @return Bin[]
     */
    public static function activeBins(array $bins): array
    {
        return array_values(array_filter(
            $bins,
            fn(Bin $b) => count($b->movements()) > 0
        ));
    }

    /**
     * Filter bins with no movements.
     *
     * @param Bin[] $bins
     * @return Bin[]
     */
    public static function inactiveBins(array $bins): array
    {
        return array_values(array_filter(
            $bins,
            fn(Bin $b) => count($b->movements()) === 0
        ));
    }
}
